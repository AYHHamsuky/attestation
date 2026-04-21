<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserRoleController extends Controller
{
    public function index(): View
    {
        $users = User::with('department')->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = array_keys(User::ROLES);
        $departments = Department::orderBy('name')->get();

        return view('admin.users.create', compact('roles', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $roles = array_keys(User::ROLES);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role' => 'required|in:'.implode(',', $roles),
            'department_id' => 'nullable|exists:departments,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'password' => Hash::make(Str::random(40)),
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?? null,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User '{$validated['name']}' created successfully.");
    }

    public function edit(User $user): View
    {
        $roles = array_keys(User::ROLES);
        $departments = Department::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:employee,hod,admin,qhse,superadmin',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User '{$user->name}' role updated to '{$validated['role']}'");
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User '{$user->name}' deleted successfully.");
    }
}
