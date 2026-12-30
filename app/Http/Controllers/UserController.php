<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAdmin();

        $users = User::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->trim()->toString();
                $query->where(fn ($query) => $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('pages.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:Admin,Staff'],
        ]);

        User::create($validated);

        return to_route('users.index')->with('status', __('User created successfully.'));
    }

    public function show(User $user): View
    {
        $this->authorizeAdmin();

        return view('pages.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->authorizeAdmin();

        return view('pages.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:Admin,Staff'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return to_route('users.index')->with('status', __('User updated successfully.'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorizeAdmin();
        abort_unless($user->isNot(auth()->user()), 403);

        $user->delete();

        return to_route('users.index')->with('status', __('User deleted successfully.'));
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);
    }
}
