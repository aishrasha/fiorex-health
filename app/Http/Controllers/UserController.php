<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Facilitie;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        // $users = User::where('role', 'customer')->get();
        $hiddenRoles = ['admin', 'customer', 'driver'];

        // $users = User::whereNotIn('role', $hiddenRoles)
        //     ->latest()
        //     ->get();
        $users = User::with('facilityData')
            ->whereNotIn('role', $hiddenRoles)
            ->latest()
            ->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        // $roles = Role::all();
        $hiddenRoles = ['admin', 'customer', 'driver'];

        $roles = Role::whereNotIn('name', $hiddenRoles)
            ->latest()
            ->get();
        $facilities = Facilitie::all();
        return view('admin.users.create', compact('roles', 'facilities'));
    }

    public function store(Request $request)
    {
        try {

            // ================= LOG REQUEST =================
            Log::info('User create request received', [
                'data' => $request->except('password')
            ]);

            // ================= VALIDATION =================
            $request->validate(
                [
                    'first_name' => 'required|string|max:255',
                    'last_name'  => 'required|string|max:255',
                    'email'      => 'required|email|unique:users,email',
                    'password'   => 'required|min:8',
                    'role'       => 'required'
                ],
                [

                    'first_name.required' => 'First name is required',
                    'email.required'      => 'Email is required',
                    'email.email'         => 'Enter valid email address',
                    'email.unique'        => 'This email already exists',

                    'password.required'   => 'Password is required',
                    'password.min'        => 'Password must be minimum 8 characters',

                    'role.required'       => 'Please select role',

                    'status.required'     => 'Please select status',
                ]
            );

            // ================= CREATE USER =================
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'facility_id'   => $request->facility_id,
                'password'   => Hash::make($request->password),
                'role'       => $request->role,
                'status' => $request->status,
            ]);

            // ================= ASSIGN ROLE =================
            $user->assignRole($request->role);

            // ================= SUCCESS LOG =================
            Log::info('User created successfully', [
                'user_id' => $user->id,
                'email'   => $user->email,
                'role'    => $user->role
            ]);

            return redirect()
                ->route('users.index')
                ->with('success', __('User created successfully.'));
        } catch (\Exception $e) {

            // ================= ERROR LOG =================
            Log::error('User creation failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $facilities = Facilitie::all();

        return view('admin.users.edit', compact('user', 'roles', 'facilities'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'facility_id' => $request->facility_id,
            'status' => $request->status,
        ]);

        // 🔥 Update Role
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted');
    }
}
