<?php

namespace App\Http\Controllers;

use App\CharacterPoint;
use App\Employee;
use App\Http\Requests\StoreCharacterPointRequest;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class CharacterPointController extends Controller
{
    private function characterRoleId()
    {
        $role = Role::whereRaw('LOWER(name) = ?', ['character'])->first();

        return $role ? (int) $role->id : 0;
    }

    public function index()
    {
        $characterRoleId = $this->characterRoleId();
        $isCharacter = $characterRoleId && (int) Auth::user()->role_id === $characterRoleId;
        $grading_disabled = !$this->isGradingAvailable();

        $query = CharacterPoint::with(['character:id,name', 'contestant:id,name,image'])
            ->whereHas('contestant', function ($q) {
                $q->where('is_active', true)->where('is_approve', true);
            });

        if ($isCharacter) {
            $query->where('character_id', Auth::id());
        }

        $points = $query->latest()->get();

        return view('character_points.index', compact('points', 'grading_disabled', 'isCharacter'));
    }

    public function create(Request $request, $candidate_id = null)
    {
        $candidate_id = $candidate_id ?? $request->candidate_id;
        $candidate_name = null;
        if ($candidate_id) {
            $candidate = Employee::publiclyListed()->where('id', $candidate_id)->first(['id', 'name']);
            $candidate_name = $candidate ? $candidate->name : null;
        }

        $character_role_id = $this->characterRoleId();
        $isCharacter = $character_role_id && (int) Auth::user()->role_id === $character_role_id;

        if ($isCharacter && $candidate_id) {
            $characters = collect();
            $candidates = collect();
        } else {
            $characters = User::where('is_deleted', false)->where('role_id', $character_role_id)->get(['id', 'name']);
            $candidates = Employee::publiclyListed()->orderBy('name')->get(['id', 'name']);
        }
        if (!$this->isGradingAvailable()) {
            $candidates = collect();
            $candidate_id = null;
            $candidate_name = null;
        }

        $grading_disabled = !$this->isGradingAvailable();

        return view('character_points.create', compact(
            'characters',
            'candidates',
            'candidate_id',
            'candidate_name',
            'character_role_id',
            'grading_disabled'
        ));
    }

    public function store(StoreCharacterPointRequest $request)
    {
        if (!$this->isGradingAvailable()) {
            return back()->with('not_permitted', trans('file.Grading is not enabled yet'));
        }

        $data = $request->validated();
        foreach (['punctuality', 'respect_instructions', 'teamwork', 'tidiness', 'initiative_leadership'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = round((float) $data[$field], 2);
            }
        }
        $point = CharacterPoint::create($data);
        $point->calculateTotal();
        $point->save();
        Cache::forget('grader_dash_stats_character_' . Auth::id());

        return redirect()->route('character_points.awaiting_candidates')->with('success', 'Point saved successfully');
    }

    public function show(CharacterPoint $character_point)
    {
        $character_point->load(['character', 'contestant']);
        return view('character_points.show', compact('character_point'));
    }

    public function edit(CharacterPoint $character_point)
    {
        $character_role_id = $this->characterRoleId();
        $characters = User::where('is_deleted', false)->where('role_id', $character_role_id)->get(['id', 'name']);
        $candidates = Employee::publiclyListed()->orderBy('name')->get(['id', 'name']);
        $point = $character_point;

        return view('character_points.edit', compact('point', 'characters', 'candidates', 'character_role_id'));
    }

    public function update(StoreCharacterPointRequest $request, $id)
    {
        if (!$this->isGradingAvailable()) {
            return back()->with('not_permitted', trans('file.Grading is not enabled yet'));
        }

        $data = $request->validated();
        foreach (['punctuality', 'respect_instructions', 'teamwork', 'tidiness', 'initiative_leadership'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = round((float) $data[$field], 2);
            }
        }
        $point = CharacterPoint::where('id', $id)->firstOrFail();
        $point->update([
            'punctuality' => $data['punctuality'],
            'respect_instructions' => $data['respect_instructions'],
            'teamwork' => $data['teamwork'],
            'tidiness' => $data['tidiness'],
            'initiative_leadership' => $data['initiative_leadership'],
        ]);
        $point->calculateTotal();
        $point->save();
        Cache::forget('grader_dash_stats_character_' . Auth::id());

        return redirect()->route('character_points.awaiting_candidates')->with('success', 'Point updated');
    }

    public function destroy(CharacterPoint $character_point)
    {
        $characterRoleId = $this->characterRoleId();
        $isCharacter = $characterRoleId && (int) Auth::user()->role_id === $characterRoleId;
        if ($isCharacter) {
            return redirect()->route('character_points.index')->with('not_permitted', 'You do not have permission to delete this!');
        }

        $role = Role::find(Auth::user()->role_id);
        if (!$role || !$role->hasPermissionTo('character_point_delete')) {
            return redirect()->route('character_points.index')->with('not_permitted', 'You do not have permission to delete this!');
        }

        $character_point->delete();
        Cache::forget('grader_dash_stats_character_' . Auth::id());
        return redirect()->route('character_points.index')->with('success', 'Point deleted');
    }

    public function getRatedContestants($characterId)
    {
        if (!$this->isGradingAvailable()) {
            return response()->json([]);
        }

        $ratedContestants = CharacterPoint::where('character_id', $characterId)
            ->pluck('candidate_id')
            ->toArray();

        $contestants = Employee::publiclyListed()->get(['id', 'name'])->map(function ($contestant) use ($ratedContestants) {
            return [
                'id' => $contestant->id,
                'name' => $contestant->name,
                'rated' => in_array($contestant->id, $ratedContestants),
            ];
        });

        return response()->json($contestants);
    }

    public function awaitingCandidates()
    {
        $user_id = (int) Auth::id();
        $character_role_id = $this->characterRoleId();
        $isCharacter = $character_role_id && (int) Auth::user()->role_id === $character_role_id;
        $adminView = !$isCharacter;
        $grading_disabled = !$this->isGradingAvailable();

        if ($grading_disabled) {
            return view('character_points.awaiting_candidates', [
                'awaiting_candidates' => collect(),
                'adminView' => $adminView,
                'grading_disabled' => true,
            ]);
        }

        $query = Employee::publiclyListed()
            ->orderBy('name')
            ->select(['id', 'name', 'image']);

        if ($isCharacter) {
            $gradedIds = CharacterPoint::where('character_id', $user_id)
                ->pluck('candidate_id')
                ->filter()
                ->unique()
                ->values()
                ->all();
            if (!empty($gradedIds)) {
                $query->whereNotIn('id', $gradedIds);
            }
        }

        $awaiting_candidates = $query->get();

        return view('character_points.awaiting_candidates', compact(
            'awaiting_candidates',
            'adminView',
            'grading_disabled'
        ));
    }

    public function deleteBySelection(Request $request)
    {
        $characterRoleId = $this->characterRoleId();
        $isCharacter = $characterRoleId && (int) Auth::user()->role_id === $characterRoleId;
        if ($isCharacter) {
            return 'You do not have permission to delete this!';
        }

        $role = Role::find(Auth::user()->role_id);
        if ($role && $role->hasPermissionTo('character_point_delete')) {
            $ids = array_filter((array) $request->ids);
            if ($ids) {
                CharacterPoint::whereIn('id', $ids)->delete();
                Cache::forget('grader_dash_stats_character_' . Auth::id());
            }
            return 'Grading deleted successfully!';
        }

        return 'You do not have permission to delete this!';
    }

    private function isGradingAvailable()
    {
        return \App\Helpers\VoteSettings::gradingEnabled();
    }
}
