<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Roles;
use App\User;
use Auth;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
       if(Auth::user()->role_id <= 2) {
            $lims_role_all = Roles::where('is_active', true)->get();
            return view('role.create', compact('lims_role_all'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }


    public function create()
    {

    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => [
                'max:255',
                    Rule::unique('roles')->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
        ]);

        $data = $request->all();
        Roles::create($data);
        return redirect('role')->with('message', 'Data inserted successfully');
    }

    public function edit($id)
    {
        if(Auth::user()->role_id <= 2) {
            $lims_role_data = Roles::find($id);
            return $lims_role_data;
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => [
                'max:255',
                Rule::unique('roles')->ignore($request->role_id)->where(function ($query) {
                    return $query->where('is_active', 1);
                }),
            ],
        ]);

        $input = $request->all();
        $lims_role_data = Roles::where('id', $input['role_id'])->first();
        $lims_role_data->update($input);
        return redirect('role')->with('message', 'Data updated successfully');
    }

    public function permission($id)
    {
        if(Auth::user()->role_id <= 2) {
            $lims_role_data = Roles::find($id);
            $permissions = Role::findByName($lims_role_data->name)->permissions;
            foreach ($permissions as $permission)
                $all_permission[] = $permission->name;
            if(empty($all_permission))
                $all_permission[] = 'dummy text';
            return view('role.permission', compact('lims_role_data', 'all_permission'));
        }
        else
            return redirect()->back()->with('not_permitted', 'Sorry! You are not allowed to access this module');
    }

    public function setPermission(Request $request)
    {
        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');

        $role = Role::firstOrCreate(['id' => $request['role_id']]);

        if($request->has('votes-index')){
            $permission = Permission::firstOrCreate(['name' => 'votes-index']);
            if(!$role->hasPermissionTo('votes-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('votes-index');

        if($request->has('votes-add')){
            $permission = Permission::firstOrCreate(['name' => 'votes-add']);
            if(!$role->hasPermissionTo('votes-add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('votes-add');

        if($request->has('votes-edit')){
            $permission = Permission::firstOrCreate(['name' => 'votes-edit']);
            if(!$role->hasPermissionTo('votes-edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('votes-edit');

        if($request->has('votes-delete')){
            $permission = Permission::firstOrCreate(['name' => 'votes-delete']);
            if(!$role->hasPermissionTo('votes-delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('votes-delete');


        if($request->has('scan-ticket')){
            $permission = Permission::firstOrCreate(['name' => 'scan-ticket']);
            if(!$role->hasPermissionTo('scan-ticket')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('scan-ticket');


        if($request->has('coins-index')){
            $permission = Permission::firstOrCreate(['name' => 'coins-index']);
            if(!$role->hasPermissionTo('coins-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('coins-index');

        if($request->has('coins-add')){
            $permission = Permission::firstOrCreate(['name' => 'coins-add']);
            if(!$role->hasPermissionTo('coins-add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('coins-add');

        if($request->has('coins-edit')){
            $permission = Permission::firstOrCreate(['name' => 'coins-edit']);
            if(!$role->hasPermissionTo('coins-edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('coins-edit');

        if($request->has('coins-delete')){
            $permission = Permission::firstOrCreate(['name' => 'coins-delete']);
            if(!$role->hasPermissionTo('coins-delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('coins-delete');


        if($request->has('announcement_index')){
            $permission = Permission::firstOrCreate(['name' => 'announcement_index']);
            if(!$role->hasPermissionTo('announcement_index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('announcement_index');

        if($request->has('announcement_add')){
            $permission = Permission::firstOrCreate(['name' => 'announcement_add']);
            if(!$role->hasPermissionTo('announcement_add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('announcement_add');

        if($request->has('announcement_edit')){
            $permission = Permission::firstOrCreate(['name' => 'announcement_edit']);
            if(!$role->hasPermissionTo('announcement_edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('announcement_edit');

        if($request->has('announcement_delete')){
            $permission = Permission::firstOrCreate(['name' => 'announcement_delete']);
            if(!$role->hasPermissionTo('announcement_delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('announcement_delete');


        if($request->has('points_index')){
            $permission = Permission::firstOrCreate(['name' => 'points_index']);
            if(!$role->hasPermissionTo('points_index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('points_index');

        if($request->has('points_add')){
            $permission = Permission::firstOrCreate(['name' => 'points_add']);
            if(!$role->hasPermissionTo('points_add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('points_add');

        if($request->has('points_edit')){
            $permission = Permission::firstOrCreate(['name' => 'points_edit']);
            if(!$role->hasPermissionTo('points_edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('points_edit');

        if($request->has('points_delete')){
            $permission = Permission::firstOrCreate(['name' => 'points_delete']);
            if(!$role->hasPermissionTo('points_delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('points_delete');


        if($request->has('ambassador_point_index')){
            $permission = Permission::firstOrCreate(['name' => 'ambassador_point_index']);
            if(!$role->hasPermissionTo('ambassador_point_index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('ambassador_point_index');

        if($request->has('ambassador_point_add')){
            $permission = Permission::firstOrCreate(['name' => 'ambassador_point_add']);
            if(!$role->hasPermissionTo('ambassador_point_add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('ambassador_point_add');

        if($request->has('ambassador_point_edit')){
            $permission = Permission::firstOrCreate(['name' => 'ambassador_point_edit']);
            if(!$role->hasPermissionTo('ambassador_point_edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('ambassador_point_edit');

        if($request->has('ambassador_point_delete')){
            $permission = Permission::firstOrCreate(['name' => 'ambassador_point_delete']);
            if(!$role->hasPermissionTo('ambassador_point_delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('ambassador_point_delete');

        if($request->has('character_point_index')){
            $permission = Permission::firstOrCreate(['name' => 'character_point_index']);
            if(!$role->hasPermissionTo('character_point_index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('character_point_index');

        if($request->has('character_point_add')){
            $permission = Permission::firstOrCreate(['name' => 'character_point_add']);
            if(!$role->hasPermissionTo('character_point_add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('character_point_add');

        if($request->has('character_point_edit')){
            $permission = Permission::firstOrCreate(['name' => 'character_point_edit']);
            if(!$role->hasPermissionTo('character_point_edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('character_point_edit');

        if($request->has('character_point_delete')){
            $permission = Permission::firstOrCreate(['name' => 'character_point_delete']);
            if(!$role->hasPermissionTo('character_point_delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('character_point_delete');


        if($request->has('contestant_ranking')){
            $permission = Permission::firstOrCreate(['name' => 'contestant_ranking']);
            if(!$role->hasPermissionTo('contestant_ranking')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('contestant_ranking');


        if($request->has('grading_setting')){
            $permission = Permission::firstOrCreate(['name' => 'grading_setting']);
            if(!$role->hasPermissionTo('grading_setting')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('grading_setting');


        if($request->has('eliminated_candidate')){
            $permission = Permission::firstOrCreate(['name' => 'eliminated_candidate']);
            if(!$role->hasPermissionTo('eliminated_candidate')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('eliminated_candidate');


        if($request->has('qualified_candidate')){
            $permission = Permission::firstOrCreate(['name' => 'qualified_candidate']);
            if(!$role->hasPermissionTo('qualified_candidate')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('qualified_candidate');


        if($request->has('see-votes')){
            $permission = Permission::firstOrCreate(['name' => 'see-votes']);
            if(!$role->hasPermissionTo('see-votes')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('see-votes');


        if($request->has('expenses-index')){
            $permission = Permission::firstOrCreate(['name' => 'expenses-index']);
            if(!$role->hasPermissionTo('expenses-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('expenses-index');

        if($request->has('expenses-add')){
            $permission = Permission::firstOrCreate(['name' => 'expenses-add']);
            if(!$role->hasPermissionTo('expenses-add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('expenses-add');

        if($request->has('expenses-edit')){
            $permission = Permission::firstOrCreate(['name' => 'expenses-edit']);
            if(!$role->hasPermissionTo('expenses-edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('expenses-edit');

        if($request->has('expenses-delete')){
            $permission = Permission::firstOrCreate(['name' => 'expenses-delete']);
            if(!$role->hasPermissionTo('expenses-delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('expenses-delete');

        if($request->has('account-index')){
            $permission = Permission::firstOrCreate(['name' => 'account-index']);
            if(!$role->hasPermissionTo('account-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('account-index');

        if($request->has('department')){
            $permission = Permission::firstOrCreate(['name' => 'department']);
            if(!$role->hasPermissionTo('department')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('department');


        if($request->has('employees-index')){
            $permission = Permission::firstOrCreate(['name' => 'employees-index']);
            if(!$role->hasPermissionTo('employees-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('employees-index');

        if($request->has('employees-add')){
            $permission = Permission::firstOrCreate(['name' => 'employees-add']);
            if(!$role->hasPermissionTo('employees-add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('employees-add');

        if($request->has('employees-edit')){
            $permission = Permission::firstOrCreate(['name' => 'employees-edit']);
            if(!$role->hasPermissionTo('employees-edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('employees-edit');

        if($request->has('employees-delete')){
            $permission = Permission::firstOrCreate(['name' => 'employees-delete']);
            if(!$role->hasPermissionTo('employees-delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('employees-delete');

        if($request->has('users-index')){
            $permission = Permission::firstOrCreate(['name' => 'users-index']);
            if(!$role->hasPermissionTo('users-index')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('users-index');

        if($request->has('users-add')){
            $permission = Permission::firstOrCreate(['name' => 'users-add']);
            if(!$role->hasPermissionTo('users-add')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('users-add');

        if($request->has('users-edit')){
            $permission = Permission::firstOrCreate(['name' => 'users-edit']);
            if(!$role->hasPermissionTo('users-edit')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('users-edit');

        if($request->has('users-delete')){
            $permission = Permission::firstOrCreate(['name' => 'users-delete']);
            if(!$role->hasPermissionTo('users-delete')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('users-delete');


        if($request->has('general_setting')){
            $permission = Permission::firstOrCreate(['name' => 'general_setting']);
            if(!$role->hasPermissionTo('general_setting')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('general_setting');


//        if($request->has('sms_setting')){
//            $permission = Permission::firstOrCreate(['name' => 'sms_setting']);
//            if(!$role->hasPermissionTo('sms_setting')){
//                $role->givePermissionTo($permission);
//            }
//        }
//        else
//            $role->revokePermissionTo('sms_setting');
//
//        if($request->has('create_sms')){
//            $permission = Permission::firstOrCreate(['name' => 'create_sms']);
//            if(!$role->hasPermissionTo('create_sms')){
//                $role->givePermissionTo($permission);
//            }
//        }
//        else
//            $role->revokePermissionTo('create_sms');



        if($request->has('dashboard')){
            $permission = Permission::firstOrCreate(['name' => 'dashboard']);
            if(!$role->hasPermissionTo('dashboard')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('dashboard');

        if($request->has('send_notification')){
            $permission = Permission::firstOrCreate(['name' => 'send_notification']);
            if(!$role->hasPermissionTo('send_notification')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('send_notification');


        if($request->has('currency')){
            $permission = Permission::firstOrCreate(['name' => 'currency']);
            if(!$role->hasPermissionTo('currency')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('currency');


        if($request->has('vote-report')){
            $permission = Permission::firstOrCreate(['name' => 'vote-report']);
            if(!$role->hasPermissionTo('vote-report')){
                $role->givePermissionTo($permission);
            }
        }
        else
            $role->revokePermissionTo('vote-report');



        return redirect('role')->with('message', 'Permission updated successfully');
    }

    public function destroy($id)
    {
        if (!config('app.user_verified'))
            return redirect()->back()->with('not_permitted', 'This feature is disable for demo!');
        $lims_role_data = Roles::find($id);
        $lims_role_data->is_active = false;
        $lims_role_data->save();
        return redirect('role')->with('not_permitted', 'Data deleted successfully');
    }
}
