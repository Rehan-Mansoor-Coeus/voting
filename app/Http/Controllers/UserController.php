<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Roles;
use App\Biller;
use App\Warehouse;
use App\CustomerGroup;
use App\Customer;
use Auth;
use Hash;
use Keygen;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Helpers\VoterVcf;
use App\Mail\UserNotification;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{

    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-index')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_user_list = User::where('is_deleted', false)->get();
            $lims_role_list = self::assignableRoles();
            return view('user.index', compact('lims_user_list', 'all_permission', 'lims_role_list'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function admin()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-index')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_user_list = User::where('is_deleted', false)->where('role_id', 1)->get();
            return view('user.admin', compact('lims_user_list', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function character()
    {
        $role = Role::find(Auth::user()->role_id);
        if ($role && $role->hasPermissionTo('users-index')) {
            $all_permission = Role::findByName($role->name)->permissions->pluck('name')->all();
            $characterRole = Role::whereRaw('LOWER(name) = ?', ['character'])->first();
            $lims_user_list = $characterRole
                ? User::where('is_deleted', false)->where('role_id', $characterRole->id)->get()
                : collect();

            return view('user.character', compact('lims_user_list', 'all_permission'));
        }

        return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function voter()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-index')){
            $permissions = Role::findByName($role->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            $lims_user_list = VoterVcf::uniqueVoters();
            return view('user.voter', compact('lims_user_list', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function exportVcf()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role || !$role->hasPermissionTo('users-index')) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $vcf = VoterVcf::build();

        return response($vcf, 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="mulema-voters.vcf"',
        ]);
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-add')){
            $lims_role_list = self::assignableRoles();
            return view('user.create', compact('lims_role_list'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function generatePassword()
    {
        $id = Keygen::numeric(6)->generate();
        return $id;
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role || !$role->hasPermissionTo('users-add')) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        $this->validate($request, [
            'name' => [
                'max:255',
                    Rule::unique('users')->where(function ($query) {
                    return $query->where('is_deleted', false);
                }),
            ],
            'email' => [
                'email',
                'max:255',
                Rule::unique('users')->where(function ($query) {
                    return $query->where('is_deleted', false);
                }),
            ],
        ]);

        if($request->role_id == 5) {
            $this->validate($request, [
                'phone_number' => [
                    'max:255',
                    Rule::unique('customers')->where(function ($query) {
                        return $query->where('is_active', 1);
                    }),
                ],
            ]);
        }
        $this->validate($request, [
            'sign' => 'image|mimes:jpg,jpeg,png,gif,svg|max:10000',
        ]);

        $this->validate($request, [
            'stemp' => 'image|mimes:jpg,jpeg,png,gif,svg|max:10000',
        ]);

        $data = $request->all();

        $message = 'User created successfully';
        try {
            Mail::send( 'mail.user_details', $data, function( $message ) use ($data)
            {
                $message->to( $data['email'] )->subject( 'User Account Details' );
            });
        }
        catch(\Exception $e){
            $message = 'User created successfully. Please setup your <a href="setting/mail_setting">mail setting</a> to send mail.';
        }
        if(!isset($data['is_active']))
            $data['is_active'] = false;
        $data['is_deleted'] = false;
        $data['password'] = bcrypt($data['password']);
        $data['phone'] = $data['phone_number'];
        User::create($data);
//        if($data['role_id'] == 5) {
//            $data['name'] = $data['customer_name'];
//            $data['phone_number'] = $data['phone'];
//            $data['is_active'] = true;
//            Customer::create($data);
//        }
        return redirect('user')->with('message1', $message);
    }

    public function edit($id)
    {
        $role = Role::find(Auth::user()->role_id);
        if($role->hasPermissionTo('users-edit')){
            $lims_user_data = User::find($id);
            $lims_role_list = Roles::where('is_active', true)->get();
            return view('user.edit', compact('lims_user_data', 'lims_role_list'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function update(Request $request, $id)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role || !$role->hasPermissionTo('users-edit')) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');


        $input = $request->except('sign', 'stemp', 'password');

        if ((int) Auth::user()->role_id !== 1) {
            foreach (['role_id', 'is_active', 'is_deleted', 'otp', 'otp_time', 'otp_verify', 'remember_token'] as $field) {
                unset($input[$field]);
            }
        }

        if(!isset($input['is_active']))
            $input['is_active'] = false;
        if(!empty($request['password']))
            $input['password'] = bcrypt($request['password']);
        $lims_user_data = User::find($id);
        $lims_user_data->update($input);
        return redirect('user')->with('message2', 'Data updated successfullly');
    }

    public function profile($id)
    {
        if ((int) Auth::id() !== (int) $id) {
            $role = Role::find(Auth::user()->role_id);
            if (!$role || !$role->hasPermissionTo('users-index')) {
                return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
            }
        }

        $lims_user_data = User::find($id);
        if (!$lims_user_data) {
            return redirect()->back()->with('not_permitted', 'User not found.');
        }

        return view('user.profile', compact('lims_user_data'));
    }

    public function profileUpdate(Request $request, $id)
    {
        if ((int) Auth::id() !== (int) $id) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $input = $request->only(['name', 'email', 'phone', 'company_name', 'whatsapp_number']);
        $lims_user_data = User::find($id);
        if (!$lims_user_data) {
            return redirect()->back()->with('not_permitted', 'User not found.');
        }
        $roleName = strtolower((string) (
            optional(Auth::user()->role)->name
            ?: optional(\DB::table('roles')->find(Auth::user()->role_id))->name
            ?: ''
        ));
        if (in_array($roleName, ['judge', 'ambassador', 'character'], true)) {
            unset($input['company_name']);
        }
        $lims_user_data->update($input);
        return redirect()->back()->with('message3', 'Data updated successfullly');
    }

    public function changePassword(Request $request, $id)
    {
        if ((int) Auth::id() !== (int) $id) {
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
        }

        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $input = $request->all();
        $lims_user_data = User::find($id);
        if($input['new_pass'] != $input['confirm_pass'])
            return redirect("user/" .  "profile/" . $id )->with('message2', "Please Confirm your new password");

        if (Hash::check($input['current_pass'], $lims_user_data->password)) {
            $lims_user_data->password = bcrypt($input['new_pass']);
            $lims_user_data->save();
        }
        else {
            return redirect("user/" .  "profile/" . $id )->with('message1', "Current Password doesn't match");
        }
        auth()->logout();
        return redirect('/');
    }

    public function deleteBySelection(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role || !$role->hasPermissionTo('users-delete')) {
            return response('Unauthorized', 403);
        }

        $user_id = $request['userIdArray'] ?? $request['ids'] ?? [];
        foreach ($user_id as $id) {
            if($id == null) {
                continue;
            }
            $lims_user_data = User::find($id);
            if(!$lims_user_data) {
                continue;
            }
            $lims_user_data->is_deleted = true;
            $lims_user_data->is_active = false;
            $lims_user_data->save();
        }
        return 'User deleted successfully!';
    }

    public function destroy($id)
    {
        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        if(Auth::id() == $id){
            return redirect('user')->with('message3', 'User cannot delete itself');
        }

        $lims_user_data = User::find($id);
        $lims_user_data->is_deleted = true;
        $lims_user_data->name = 'deleted';
        $lims_user_data->password = 'deleted';
        $lims_user_data->is_active = false;
        $lims_user_data->save();

        return redirect('user')->with('message3', 'Data deleted successfullly');
    }

    /** Platform roles shown when creating or assigning users. */
    public static function assignableRoles()
    {
        $roles = Roles::where('is_active', true)
            ->where(function ($query) {
                $query->whereIn('id', [1, 2, 3])
                    ->orWhereIn('name', ['judge', 'ambassador', 'character', 'admin', 'contestant', 'musician', 'voter']);
            })
            ->orderBy('id')
            ->get()
            ->unique('id')
            ->values();

        if (!$roles->pluck('id')->contains(2)) {
            $roles->push((object) ['id' => 2, 'name' => 'contestant']);
        }
        if (!$roles->pluck('id')->contains(3)) {
            $roles->push((object) ['id' => 3, 'name' => 'voter']);
        }

        return $roles->sortBy('id')->values();
    }
}
