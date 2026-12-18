<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;


class RoleController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'customer') {
            // customer login → hide admin roles
            $roles = Role::whereNotIn('name', [
                'Admin',
            ])->get();
        } else {
            // admin login → show all roles
            $roles = Role::all();
        }
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        // $permissions = Permission::all(); 
       $permissions = Permission::where('type', '!=', 'Earnings')
        ->where('name', '!=', 'view-earnings')
        ->get();
        return view('admin.roles.create', compact('permissions'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|unique:roles,name',
    //         'permissions' => 'required|array',
    //     ]);

    //     $role = Role::create(['name' => $request->name]);
    //     $role->syncPermissions($request->permissions);

    //     return redirect()->route('roles.index')->with('success', 'Role created successfully');
    // }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:roles,name',

            'permissions' => 'required|array',

        ]);

        DB::beginTransaction();

        try {

            $roleName = trim($request->name);
            $role = Role::create([

                'name' => $roleName,

                'guard_name' => 'web',

            ]);

            $role->syncPermissions($request->permissions);

            $column = DB::select("
            SHOW COLUMNS
            FROM users
            WHERE Field = 'role'
        ");

            preg_match("/^enum\((.*)\)$/", $column[0]->Type, $matches);

            $values = str_getcsv($matches[1], ',', "'");

            // clean enum values
            $values = array_map(function ($value) {

                return trim($value, "' ");
            }, $values);

            if (!in_array($roleName, $values)) {

                $values[] = $roleName;

                $enumValues = "'" . implode("','", $values) . "'";

                DB::statement("
                ALTER TABLE users
                MODIFY role ENUM($enumValues)
                NOT NULL
            ");
            }

            DB::commit();

            return redirect()
                ->route('roles.index')
                ->with('success', 'Role created successfully');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Role $role)
    {
        // $permissions = Permission::all();
        $permissions = Permission::where('type', '!=', 'Earnings')
        ->where('name', '!=', 'view-earnings')
        ->get();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'required|array',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully');
    }
}
