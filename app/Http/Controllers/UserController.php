<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        // Authorization: Only users with users.manage permission can view users
        abort_unless(auth()->user()->can('users.manage'), 403, 'Unauthorized to manage users');

        $users = User::with('roles')->get();
        return response()->json($users);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        // Authorization: Only users with users.manage permission can create users
        abort_unless(auth()->user()->can('users.manage'), 403, 'Unauthorized to manage users');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role_ids' => 'sometimes|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        // Attach roles if provided
        if (isset($validated['role_ids'])) {
            $user->roles()->attach($validated['role_ids']);
        }

        return response()->json($user->load('roles'), 201);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        // Authorization: Only users with users.manage permission can view users
        abort_unless(auth()->user()->can('users.manage'), 403, 'Unauthorized to manage users');

        return response()->json($user->load('roles'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        // Authorization: Only users with users.manage permission can update users
        abort_unless(auth()->user()->can('users.manage'), 403, 'Unauthorized to manage users');

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|required|string|min:8',
            'role_ids' => 'sometimes|array',
            'role_ids.*' => 'exists:roles,id',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);

        // Sync roles if provided
        if (isset($validated['role_ids'])) {
            $user->roles()->sync($validated['role_ids']);
        }

        return response()->json($user->load('roles'));
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Authorization: Only users with users.manage permission can delete users
        abort_unless(auth()->user()->can('users.manage'), 403, 'Unauthorized to manage users');

        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }
}
