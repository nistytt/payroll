<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use App\Permission;
use App\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * create role view
     */
    public function create()
    {
        PermissionHelper::check(["settings-all"]);
        return view('role.create', ['permission' => Permission::all()->groupBy('group_name'), 'header_title' => 'Create Role And Assign permissions']);
    }

    /**
     * show role view
     */
    public function show()
    {
        PermissionHelper::check(["settings-all"]);
        return view('role.show', ['roles' => Role::all(), 'header_title' => 'Create Role And Assign permissions']);
    }

    /**
     * edit role view
     */
    public function edit($id)
    {
        PermissionHelper::check(["settings-all"]);
        return view('role.edit', [
            'role' => Role::find($id),
            'permission' => Permission::all()->groupBy('group_name'),
            'header_title' => 'Create Role And Assign permissions'
        ]);
    }

    /**
     * create role view
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["settings-all"]);
        $request->validate([
            'role_name' => ['required', 'unique:roles,name'],
            'permissions' => ['required'],
        ]);

        Role::create([
            'name' => $request->role_name,
            'permissions' => json_encode($request->permissions, true),
        ]);

        return redirect()->back()->with('success', 'Created successfully.');
    }



    /**
     * edit role view
     */
    public function update(Request $request)
    {
        PermissionHelper::check(["settings-all"]);
        $request->validate([
            'permissions' => ['required'],
        ]);
        if (Role::where([['name', $request->role_name], ['id', '!=', $request->id]])->first()) {
            return redirect()->back()->with('error', 'Role name already exists.');
        }
        Role::where('id', $request->id)->update([
            'name' => $request->role_name,
            'permissions' => json_encode($request->permissions, true),
        ]);

        return redirect()->back()->with('success', 'Updated successfully.');
    }

    /**
     * delete role view
     */
    public function destroy($id)
    {
        PermissionHelper::check(["settings-all"]);
        Role::where('id', $id)->delete();
        return redirect()->route('role.show')->with('success', 'Deleted successfully.');
    }
}
