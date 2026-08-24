<?php

namespace App\Http\Controllers;

use App\Booking;
use App\BookingProduct;
use App\Category;
use App\Employee;
use App\GeneralSetting;
use App\AmbassadorPoint;
use App\CharacterPoint;
use App\Judge;
use App\Point;
use App\Ticket;
use Illuminate\Http\Request;
use App\Product;
use App\ProductPurchase;
use App\Product_Sale;
use App\ProductQuotation;
use App\Sale;
use App\Purchase;
use App\Quotation;
use App\Transfer;
use App\Returns;
use App\ProductReturn;
use App\ReturnPurchase;
use App\ProductTransfer;
use App\PurchaseProductReturn;
use App\Payment;
use App\Warehouse;
use App\Product_Warehouse;
use App\Expense;
use App\Department;
use App\Helpers\ReportPeriod;
use App\Payroll;
use App\User;
use App\Customer;
use App\Supplier;
use App\Variant;
use App\ProductVariant;
use DB;
use Auth;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ReportController extends Controller
{

    public function votingReport(Request $request)
    {
        $start_date = null;
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('vote-report')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            if($request->start_date) {
                $start_date = $request->start_date;
                $end_date = $request->end_date;
            }
            else {
                $start_date = '2023-07-01';
                $end_date = date('Y-m-d');
            }


            $votes = DB::table('votes')
                ->select('votes.musician_id', DB::raw('SUM(votes.vote) as total_vote'))
                ->join('employees', 'employees.id', '=', 'votes.musician_id')
                ->whereDate('votes.created_at', '>=', $start_date)
                ->whereDate('votes.created_at', '<=', $end_date)
                ->where('employees.is_active', true)
                ->where('votes.status', true)
                ->orderBy('total_vote', 'desc')
                ->groupBy('votes.musician_id')
                ->get();

            return view('report.voting', compact('start_date', 'end_date', 'votes', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function ticketPurchaseReport(Request $request)
    {
        $start_date = null;
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('vote-report')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            if($request->start_date) {
                $start_date = $request->start_date;
                $end_date = $request->end_date;
            }
            else {
                $start_date = '2023-07-01';
                $end_date = date('Y-m-d');
            }
            $status = $request->status ?? 2;

            $tickets = Ticket::with('product')->where('status', 1)
                ->whereDate('created_at', '>=', $start_date)
                ->whereDate('created_at', '<=', $end_date);

            if ($status == 0) {
                $tickets = $tickets->where('is_used', 0);
            } elseif ($status == 1) {
                $tickets = $tickets->where('is_used', 1);
            }
            $tickets =  $tickets->orderBy('created_at', 'desc')->get();

            return view('report.ticket-purchase', compact('start_date', 'end_date', 'tickets', 'all_permission', 'status'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function contestantRanking() {

        $general_setting = GeneralSetting::latest()->first();
        $judges_percentage = $general_setting->judge_percentage;
        $ambassadors_percentage = $general_setting->ambassador_percentage;
        $vote_percentage = $general_setting->vote_percentage;

        $character_percentage = (int) ($general_setting->character_percentage ?? 0);

        $contestants = $this->buildContestantRankingScores(
            $vote_percentage,
            $judges_percentage,
            $character_percentage
        );

        $number_of_elimination = max(0, (int) $general_setting->number_of_elimination);

        return view('report.ranking', compact(
            'contestants',
            'number_of_elimination',
            'vote_percentage',
            'judges_percentage',
            'ambassadors_percentage',
            'character_percentage'
        ));
    }

    /**
     * Build ranked contestant rows. Scoring math is unchanged; exposes score_votes /
     * score_points for display as /vote% and /judge%.
     */
    protected function buildContestantRankingScores($vote_percentage, $judges_percentage, $character_percentage = 0)
    {
        $maxVotes = DB::table('votes')
            ->where('status', 1)
            ->selectRaw('SUM(vote) as total_votes, musician_id')
            ->groupBy('musician_id')
            ->orderByDesc('total_votes')
            ->limit(1)
            ->value('total_votes');

        $judges_count = Judge::where('is_active', true)->count();

        $character_count = 0;
        $hasCharacterTable = \Schema::hasTable('character_points');
        if ($hasCharacterTable) {
            $characterRole = Role::whereRaw('LOWER(name) = ?', ['character'])->first();
            if ($characterRole) {
                $character_count = User::where('role_id', $characterRole->id)
                    ->where('is_deleted', false)
                    ->count();
            }
        }

        $query = DB::table('employees')->where('is_active', true)->where('is_approve', true)
            ->leftJoin('votes', function ($join) {
                $join->on('votes.musician_id', '=', 'employees.id')
                    ->where('votes.status', 1);
            })
            ->leftJoin(DB::raw('(SELECT candidate_id, SUM(total) as total_points FROM points GROUP BY candidate_id) as p'), 'employees.id', '=', 'p.candidate_id')
            ->leftJoin(DB::raw('(SELECT candidate_id, SUM(points) as total_ambassador_points FROM ambassador_points GROUP BY candidate_id) as ap'), 'employees.id', '=', 'ap.candidate_id');

        if ($hasCharacterTable) {
            $query->leftJoin(DB::raw('(SELECT candidate_id, SUM(total) as total_character_points FROM character_points GROUP BY candidate_id) as cp'), 'employees.id', '=', 'cp.candidate_id');
        }

        $select = [
            'employees.id',
            'employees.name',
            DB::raw('COALESCE(p.total_points, 0) as total_points'),
            DB::raw('COALESCE(ap.total_ambassador_points, 0) as total_ambassador_points'),
            DB::raw('SUM(votes.vote) as total_votes'),
        ];
        $groupBy = ['employees.id', 'employees.name', 'p.total_points', 'ap.total_ambassador_points'];
        if ($hasCharacterTable) {
            $select[] = DB::raw('COALESCE(cp.total_character_points, 0) as total_character_points');
            $groupBy[] = 'cp.total_character_points';
        } else {
            $select[] = DB::raw('0 as total_character_points');
        }

        return $query
            ->select($select)
            ->groupBy($groupBy)
            ->get()
            ->map(function ($row) use ($maxVotes, $judges_count, $judges_percentage, $vote_percentage, $character_count, $character_percentage) {
                $score_points = ($row->total_points / $judges_count * $judges_percentage / 100);
                $score_ambassador = $row->total_ambassador_points;
                $score_votes = $maxVotes > 0 ? (($row->total_votes / $maxVotes) * $vote_percentage) : 0;
                $score_character = ($character_count > 0)
                    ? ($row->total_character_points / $character_count * $character_percentage / 100)
                    : 0;

                $row->score_points = $score_points;
                $row->score_ambassador = $score_ambassador;
                $row->score_character = $score_character;
                $row->total_character_points = $row->total_character_points ?? 0;
                $row->score_votes = $score_votes;
                $row->final_score = $score_points + $score_ambassador + $score_character + $score_votes;

                return $row;
            })
            ->sortByDesc('final_score')
            ->values();
    }

    /** Per-contestant breakdown of Judge and Ambassador grades. */
    public function contestantGradingDetail($id)
    {
        $contestant = Employee::where('is_active', true)->findOrFail($id);

        $judgeScores = Point::with('judge')
            ->where('candidate_id', $contestant->id)
            ->orderByDesc('total')
            ->get();

        $ambassadorScores = AmbassadorPoint::with('ambassador')
            ->where('candidate_id', $contestant->id)
            ->orderByDesc('points')
            ->get();

        $characterScores = collect();
        if (\Schema::hasTable('character_points')) {
            $characterScores = CharacterPoint::with('character')
                ->where('candidate_id', $contestant->id)
                ->orderByDesc('total')
                ->get();
        }

        $judgeTotal = (float) $judgeScores->sum('total');
        $ambassadorTotal = (float) $ambassadorScores->sum('points');
        $characterTotal = (float) $characterScores->sum('total');
        $votesTotal = (int) \DB::table('votes')
            ->where('status', 1)
            ->where('musician_id', $contestant->id)
            ->sum('vote');

        return view('report.contestant_grading', compact(
            'contestant',
            'judgeScores',
            'ambassadorScores',
            'characterScores',
            'judgeTotal',
            'ambassadorTotal',
            'characterTotal',
            'votesTotal'
        ));
    }

    public function qualifiedContestantRanking() {

        $general_setting = GeneralSetting::latest()->first();
        $judges_percentage = $general_setting->judge_percentage;
        $ambassadors_percentage = $general_setting->ambassador_percentage;
        $vote_percentage = $general_setting->vote_percentage;
        $character_percentage = (int) ($general_setting->character_percentage ?? 0);
        $number_of_elimination = max(0, (int) $general_setting->number_of_elimination);

        $contestants = $this->buildContestantRankingScores($vote_percentage, $judges_percentage, $character_percentage);

        $total = $contestants->count();
        $elimN = min($number_of_elimination, $total);
        $contestants = $contestants->slice(0, max(0, $total - $elimN))->values();

        return view('report.qualified', compact(
            'contestants',
            'number_of_elimination',
            'vote_percentage',
            'judges_percentage',
            'ambassadors_percentage',
            'character_percentage'
        ));
    }

    public function eliminatedContestantRanking() {

        $general_setting = GeneralSetting::latest()->first();
        $judges_percentage = $general_setting->judge_percentage;
        $ambassadors_percentage = $general_setting->ambassador_percentage;
        $vote_percentage = $general_setting->vote_percentage;
        $character_percentage = (int) ($general_setting->character_percentage ?? 0);
        $number_of_elimination = max(0, (int) $general_setting->number_of_elimination);

        $contestants = $this->buildContestantRankingScores($vote_percentage, $judges_percentage, $character_percentage);

        $total = $contestants->count();
        $elimN = min($number_of_elimination, $total);
        $contestants = $contestants->slice(max(0, $total - $elimN), $elimN)->values();

        $all_permission = [];
        $role = Role::find(Auth::user()->role_id);
        if ($role) {
            foreach (Role::findByName($role->name)->permissions as $permission) {
                $all_permission[] = $permission->name;
            }
        }

        return view('report.eliminated', compact(
            'contestants',
            'number_of_elimination',
            'vote_percentage',
            'judges_percentage',
            'ambassadors_percentage',
            'character_percentage',
            'all_permission'
        ));
    }

    public function eliminateContestants()
    {
        $general_setting = GeneralSetting::latest()->first();
        $judges_percentage = $general_setting->judge_percentage;
        $vote_percentage = $general_setting->vote_percentage;
        $character_percentage = (int) ($general_setting->character_percentage ?? 0);

        $contestants = $this->buildContestantRankingScores($vote_percentage, $judges_percentage, $character_percentage);

        $contestants = $contestants->slice(-$general_setting->number_of_elimination);
        Employee::where('id', '>', 0)->update(['is_eliminate' => false]);
        if (!$contestants->isEmpty()) {
            foreach ($contestants as $contestant) {
                Employee::where('id', $contestant->id)->update(['is_eliminate' => true]);
            }
        };

        return redirect()->route('report.contestant.eliminated')->with('message', 'Eliminated contestant list is ready');
    }

    public function reportCentre()
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        return view('report.centre');
    }

    public function votesByRegionReport(Request $request)
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        list($start_date, $end_date, $period) = ReportPeriod::resolve($request);
        $department_id = $request->input('department_id');

        $query = DB::table('votes')
            ->join('employees', 'employees.id', '=', 'votes.musician_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->where('votes.status', true)
            ->whereDate('votes.created_at', '>=', $start_date)
            ->whereDate('votes.created_at', '<=', $end_date);

        if ($department_id) {
            $query->where('employees.department_id', $department_id);
        }

        $rows = $query
            ->select(
                DB::raw('COALESCE(departments.name, "Unassigned") as region'),
                DB::raw('SUM(votes.vote) as total_votes'),
                DB::raw('COUNT(DISTINCT votes.musician_id) as contestants'),
                DB::raw('COALESCE(SUM(votes.grand_total), 0) as revenue')
            )
            ->groupBy('region')
            ->orderByDesc('total_votes')
            ->get();

        $contestantRows = DB::table('votes')
            ->join('employees', 'employees.id', '=', 'votes.musician_id')
            ->leftJoin('departments', 'departments.id', '=', 'employees.department_id')
            ->where('votes.status', true)
            ->whereDate('votes.created_at', '>=', $start_date)
            ->whereDate('votes.created_at', '<=', $end_date)
            ->when($department_id, function ($q) use ($department_id) {
                $q->where('employees.department_id', $department_id);
            })
            ->select(
                'employees.name as contestant',
                DB::raw('COALESCE(departments.name, "Unassigned") as region'),
                DB::raw('SUM(votes.vote) as total_votes')
            )
            ->groupBy('employees.id', 'employees.name', 'region')
            ->orderByDesc('total_votes')
            ->get();

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        if ($request->input('export') === 'csv') {
            return $this->csvDownload('votes-by-region.csv', ['Region', 'Total Votes', 'Contestants', 'Revenue'], $rows->map(function ($r) {
                return [$r->region, $r->total_votes, $r->contestants, $r->revenue];
            }));
        }
        if ($request->input('export') === 'pdf') {
            return $this->pdfDownload('report.exports.table', [
                'title' => 'Votes by Region',
                'headers' => ['Region', 'Total Votes', 'Contestants', 'Revenue'],
                'rows' => $rows,
                'start_date' => $start_date,
                'end_date' => $end_date,
            ], 'votes-by-region.pdf');
        }

        return view('report.votes-by-region', compact('rows', 'contestantRows', 'start_date', 'end_date', 'period', 'departments', 'department_id'));
    }

    public function ticketSalesSummaryReport(Request $request)
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        list($start_date, $end_date, $period) = ReportPeriod::resolve($request);
        $category_id = $request->input('category_id');

        $query = DB::table('tickets')
            ->join('products', 'products.id', '=', 'tickets.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('tickets.status', 1)
            ->whereDate('tickets.created_at', '>=', $start_date)
            ->whereDate('tickets.created_at', '<=', $end_date);

        if ($category_id) {
            $query->where('products.category_id', $category_id);
        }

        $rows = (clone $query)
            ->select(
                DB::raw('COALESCE(categories.name, "General") as event'),
                DB::raw('SUM(tickets.qty) as tickets_sold'),
                DB::raw('COALESCE(SUM(tickets.total_amount), SUM(tickets.qty * COALESCE(tickets.price, products.price, 0)), 0) as revenue')
            )
            ->groupBy('event')
            ->orderByDesc('tickets_sold')
            ->get();

        $totals = (clone $query)->selectRaw('SUM(tickets.qty) as tickets_sold, COALESCE(SUM(tickets.total_amount), 0) as revenue')->first();
        $events = Category::where('is_active', true)->orderBy('name')->get();

        if ($request->input('export') === 'csv') {
            return $this->csvDownload('ticket-sales.csv', ['Event', 'Tickets Sold', 'Revenue'], $rows->map(function ($r) {
                return [$r->event, $r->tickets_sold, $r->revenue];
            }));
        }
        if ($request->input('export') === 'pdf') {
            return $this->pdfDownload('report.exports.table', [
                'title' => 'Ticket Sales',
                'headers' => ['Event', 'Tickets Sold', 'Revenue'],
                'rows' => $rows,
                'start_date' => $start_date,
                'end_date' => $end_date,
            ], 'ticket-sales.pdf');
        }

        return view('report.ticket-sales-summary', compact('rows', 'totals', 'start_date', 'end_date', 'period', 'events', 'category_id'));
    }

    public function contestantsListReport(Request $request)
    {
        if (!$this->canAccessContestantList()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $department_id = $request->input('department_id');
        $approvedOnly = filter_var($request->input('approved_only'), FILTER_VALIDATE_BOOLEAN)
            || $request->input('source') === 'contestants';
        $rows = $this->buildContestantsListRows($department_id, $approvedOnly);
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        if ($request->input('export') === 'csv') {
            return $this->csvDownload('contestants.csv', ['Name', 'Region', 'Email', 'Phone', 'Approved', 'Total Votes'], $rows->map(function ($r) {
                return [$r->name, $r->region, $r->email, $r->phone, $r->approved, $r->total_votes];
            }));
        }
        if ($request->input('export') === 'pdf') {
            $namesOnly = filter_var($request->input('names_only'), FILTER_VALIDATE_BOOLEAN);
            return $this->downloadContestantsListPdf($rows, $department_id, $namesOnly);
        }

        return view('report.contestants-list', compact('rows', 'departments', 'department_id'));
    }

    /**
     * One-click branded PDF from Contestants admin (same look as Elimination / Qualified PDFs).
     * Pass names_only=1 to match the on-screen "Names only" filter.
     */
    public function generateContestantsListPdf(Request $request)
    {
        if (!$this->canAccessContestantList()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $department_id = $request->input('department_id');
        $namesOnly = filter_var($request->input('names_only'), FILTER_VALIDATE_BOOLEAN);
        $rows = $this->buildContestantsListRows($department_id, true);

        return $this->downloadContestantsListPdf($rows, $department_id, $namesOnly);
    }

    private function canAccessContestantList()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role) {
            return false;
        }
        return $role->hasPermissionTo('vote-report') || $role->hasPermissionTo('employees-index');
    }

    private function buildContestantsListRows($department_id = null, $approvedOnly = false)
    {
        $voteTotals = DB::table('votes')
            ->select('musician_id', DB::raw('COALESCE(SUM(vote),0) as total_votes'))
            ->where('status', true)
            ->groupBy('musician_id')
            ->pluck('total_votes', 'musician_id');

        $query = Employee::with('departments')
            ->where('is_active', true)
            ->when($approvedOnly, function ($q) {
                $q->where('is_approve', true)
                    ->where(function ($q2) {
                        $q2->whereNull('is_eliminate')
                            ->orWhere('is_eliminate', 0)
                            ->orWhere('is_eliminate', false);
                    });
            })
            ->when($department_id, function ($q) use ($department_id) {
                $q->where('department_id', $department_id);
            })
            ->orderBy('name');

        return $query->get()->map(function ($e) use ($voteTotals) {
            return (object) [
                'name' => $e->name,
                'region' => optional($e->departments)->name ?? 'Unassigned',
                'email' => $e->email,
                'phone' => $e->phone_number,
                'approved' => $e->is_approve ? 'Yes' : 'No',
                'total_votes' => (int) ($voteTotals[$e->id] ?? 0),
            ];
        });
    }

    private function downloadContestantsListPdf($rows, $department_id = null, $namesOnly = false)
    {
        $siteTitle = optional(GeneralSetting::latest()->first())->site_title ?: 'MULEMA GOSPEL';
        $regionName = null;
        if ($department_id) {
            $regionName = optional(Department::find($department_id))->name;
        }
        $subtitle = $rows->count() . ' contestant' . ($rows->count() === 1 ? '' : 's');
        if ($namesOnly) {
            $subtitle .= ' · Names only';
        }
        if ($regionName) {
            $subtitle .= ' · ' . $regionName;
        }

        $filename = $namesOnly ? 'contestant-list-names.pdf' : 'contestant-list.pdf';

        return $this->pdfDownload('report.exports.contestants-list', [
            'siteTitle' => $siteTitle,
            'listLabel' => 'CONTESTANT LIST',
            'subtitle' => $subtitle,
            'generatedAt' => now()->format('d M Y H:i'),
            'headerColor' => '#0a2350',
            'bannerSoft' => '#dbeafe',
            'altRow' => '#eff6ff',
            'lightRow' => '#f8fafc',
            'lineColor' => '#cbd5e1',
            'rows' => $rows,
            'namesOnly' => (bool) $namesOnly,
        ], $filename, 'portrait');
    }

    public function incomeExpenseReport(Request $request)
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        list($start_date, $end_date, $period) = ReportPeriod::resolve($request);
        $department_id = $request->input('department_id');

        $voteIncomeQuery = DB::table('votes')
            ->join('employees', 'employees.id', '=', 'votes.musician_id')
            ->where('votes.status', true)
            ->whereDate('votes.created_at', '>=', $start_date)
            ->whereDate('votes.created_at', '<=', $end_date);
        if ($department_id) {
            $voteIncomeQuery->where('employees.department_id', $department_id);
        }
        $voteIncome = (float) $voteIncomeQuery->sum('grand_total');

        $ticketIncome = (float) DB::table('tickets')
            ->where('status', 1)
            ->whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->sum('total_amount');

        $expenses = (float) Expense::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->sum('amount');

        $incomeRows = collect([
            (object) ['source' => 'Vote payments', 'amount' => $voteIncome],
            (object) ['source' => 'Ticket sales', 'amount' => $ticketIncome],
        ]);

        $expenseRows = Expense::whereDate('created_at', '>=', $start_date)
            ->whereDate('created_at', '<=', $end_date)
            ->orderByDesc('created_at')
            ->get(['reference_no', 'amount', 'note', 'created_at']);

        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $totalIncome = $voteIncome + $ticketIncome;
        $net = $totalIncome - $expenses;

        if ($request->input('export') === 'csv') {
            $csvRows = $incomeRows->map(function ($r) {
                return ['Income: ' . $r->source, $r->amount];
            })->merge($expenseRows->map(function ($r) {
                return ['Expense: ' . ($r->reference_no ?: $r->note), $r->amount];
            }));
            return $this->csvDownload('income-expense.csv', ['Item', 'Amount'], $csvRows);
        }
        if ($request->input('export') === 'pdf') {
            return $this->pdfDownload('report.income-expense-pdf', compact(
                'incomeRows', 'expenseRows', 'totalIncome', 'expenses', 'net', 'start_date', 'end_date'
            ), 'income-expense.pdf');
        }

        return view('report.income-expense', compact(
            'incomeRows', 'expenseRows', 'totalIncome', 'expenses', 'net',
            'start_date', 'end_date', 'period', 'departments', 'department_id'
        ));
    }

    /**
     * Selection page: pick one contestant or all, then generate anonymized grading report.
     */
    public function detailedGradingReport(Request $request)
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $contestants = Employee::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'image']);

        return view('report.detailed-grading', compact('contestants'));
    }

    /**
     * Generate anonymized detailed grading report (HTML or PDF) for selected contestants.
     */
    public function detailedGradingReportGenerate(Request $request)
    {
        if (!$this->canAccessReports()) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $selectAll = $request->has('select_all') && (string) $request->input('select_all') !== '0';
        $ids = $request->input('contestant_ids', []);
        if (!is_array($ids)) {
            $ids = [$ids];
        }
        $ids = array_values(array_unique(array_filter(array_map(function ($id) {
            return (is_numeric($id) && (int) $id > 0) ? (int) $id : null;
        }, $ids))));

        if ($selectAll) {
            $ids = Employee::where('is_active', true)->orderBy('name')->pluck('id')->map(function ($id) {
                return (int) $id;
            })->all();
        }

        if (count($ids) === 0) {
            return redirect()->route('report.detailed.grading')
                ->with('not_permitted', 'Please select at least one contestant.');
        }

        $reports = $this->buildAnonymizedGradingReports($ids);
        $general_setting = GeneralSetting::latest()->first();
        $siteTitle = $general_setting->site_title ?? 'MULEMA GOSPEL';
        $generatedAt = now()->format('d M Y H:i');

        if ($request->input('export') === 'pdf') {
            $filename = count($reports) === 1
                ? 'detailed-grading-' . \Illuminate\Support\Str::slug($reports[0]['contestant_name'] ?? 'contestant') . '.pdf'
                : 'detailed-grading-all.pdf';

            return $this->pdfDownload(
                'report.exports.detailed-grading',
                compact('reports', 'siteTitle', 'generatedAt'),
                $filename,
                'portrait'
            );
        }

        return view('report.detailed-grading-result', compact('reports', 'siteTitle', 'generatedAt'));
    }

    /**
     * Build anonymized grading payloads (Judge 1..N, Ambassador 1..N + judge criteria).
     */
    private function buildAnonymizedGradingReports(array $ids)
    {
        $criteriaMeta = [
            'depth' => [
                'label' => 'Depth and atmosphere / Spiritual impact',
                'short' => 'Depth',
                'max' => 20,
            ],
            'accuracy' => [
                'label' => 'Accuracy (Intonation/Rhythm, diction/articulation, vocal technique)',
                'short' => 'Accuracy',
                'max' => 30,
            ],
            'interpretation' => [
                'label' => 'Interpretation, emotion and heartfelt engagement, originality and style',
                'short' => 'Interpretation',
                'max' => 20,
            ],
            'song_choice' => [
                'label' => 'Choice of song & Key, microphone technique',
                'short' => 'Song & Key',
                'max' => 10,
            ],
            'overall_presentation' => [
                'label' => 'General presentation',
                'short' => 'Presentation',
                'max' => 20,
            ],
        ];

        $employees = Employee::where('is_active', true)
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $reports = [];
        foreach ($ids as $id) {
            $contestant = $employees->get($id);
            if (!$contestant) {
                continue;
            }

            $judgeScores = Point::where('candidate_id', $contestant->id)
                ->orderByDesc('total')
                ->orderBy('id')
                ->get();

            $ambassadorScores = AmbassadorPoint::where('candidate_id', $contestant->id)
                ->orderByDesc('points')
                ->orderBy('id')
                ->get();

            $judgeCount = $judgeScores->count();
            $judgeTotal = (float) $judgeScores->sum('total');
            $overallScore = $judgeCount > 0 ? round($judgeTotal / $judgeCount, 2) : null;
            $ambassadorTotal = (float) $ambassadorScores->sum('points');
            $votesTotal = (int) DB::table('votes')
                ->where('status', 1)
                ->where('musician_id', $contestant->id)
                ->sum('vote');

            $judges = [];
            foreach ($judgeScores->values() as $index => $point) {
                $criteria = [];
                foreach ($criteriaMeta as $field => $meta) {
                    $criteria[] = [
                        'field' => $field,
                        'label' => $meta['label'],
                        'score' => (float) ($point->{$field} ?? 0),
                        'max' => $meta['max'],
                        'highlight' => $field === 'accuracy',
                    ];
                }
                $judges[] = [
                    'label' => 'Judge ' . ($index + 1),
                    'total' => (float) $point->total,
                    'criteria' => $criteria,
                ];
            }

            $ambassadors = [];
            foreach ($ambassadorScores->values() as $index => $row) {
                $ambassadors[] = [
                    'label' => 'Ambassador ' . ($index + 1),
                    'points' => (float) $row->points,
                ];
            }

            // Average rubric scores across judges (for bar chart)
            $rubricChart = [];
            foreach ($criteriaMeta as $field => $meta) {
                $avg = $judgeCount > 0
                    ? round((float) $judgeScores->avg($field), 2)
                    : 0.0;
                $percent = $meta['max'] > 0 ? min(100, round(($avg / $meta['max']) * 100, 1)) : 0;
                $rubricChart[] = [
                    'field' => $field,
                    'short' => $meta['short'],
                    'label' => $meta['label'],
                    'average' => $avg,
                    'max' => $meta['max'],
                    'percent' => $percent,
                    'highlight' => $field === 'accuracy',
                ];
            }

            $reports[] = [
                'contestant_id' => $contestant->id,
                'contestant_name' => $contestant->name,
                'contestant_image' => $contestant->image,
                'judge_total' => $judgeTotal,
                'judge_count' => $judgeCount,
                'overall_score' => $overallScore,
                'ambassador_total' => $ambassadorTotal,
                'votes_total' => $votesTotal,
                'judges' => $judges,
                'ambassadors' => $ambassadors,
                'rubric_chart' => $rubricChart,
            ];
        }

        return $reports;
    }

    private function canAccessReports()
    {
        $role = Role::find(Auth::user()->role_id);
        return $role && $role->hasPermissionTo('vote-report');
    }

    private function csvDownload($filename, array $headers, $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, is_array($row) ? $row : (array) $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function pdfDownload($view, array $data, $filename, $orientation = 'landscape')
    {
        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return redirect()->back()->with('not_permitted', 'PDF export is not available.');
        }
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data)->setPaper('a4', $orientation);
        return $pdf->download($filename);
    }

}
