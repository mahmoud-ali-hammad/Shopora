<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $admins = User::admins()->latest()->get();

        return view('super-admin.admins.index', [
            'title' => 'Manage Admins',
            'admins' => $admins,
        ]);
    }

    public function create(): View
    {
        return view('super-admin.admins.create', [
            'title' => 'Add Admin',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Admin,
        ]);

        return redirect()
            ->route('super-admin.admins.index')
            ->with('success', 'Admin account created successfully.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            return back()->with('error', 'Only admin accounts can be removed here.');
        }

        $admin->delete();

        return redirect()
            ->route('super-admin.admins.index')
            ->with('success', 'Admin account removed.');
    }
}
