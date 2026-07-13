<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        return view('admin.clients.index', [
            'title' => 'Clients',
            'clients' => User::clients()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.create', [
            'title' => 'Add Client',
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
            'role' => UserRole::Client,
        ]);

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client created successfully.');
    }

    public function edit(User $client): View
    {
        abort_unless($client->isClient(), 404);

        return view('admin.clients.edit', [
            'title' => 'Edit Client',
            'client' => $client,
        ]);
    }

    public function update(Request $request, User $client): RedirectResponse
    {
        abort_unless($client->isClient(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($client->id),
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $client->name = $validated['name'];
        $client->email = $validated['email'];

        if (! empty($validated['password'])) {
            $client->password = $validated['password'];
        }

        $client->save();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(User $client): RedirectResponse
    {
        abort_unless($client->isClient(), 404);

        $client->delete();

        return redirect()
            ->route('admin.clients.index')
            ->with('success', 'Client removed.');
    }
}
