<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $role = $request->string('role')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $users = User::query()
            ->when(in_array($role, User::ROLES, true), fn ($query) => $query->where('role', $role))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('email', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'q'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        $user = new User([
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ]);

        return view('admin.users.form', compact('user'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->safe()->only(['name', 'role', 'password']);
        $data['email'] = mb_strtolower(trim($request->string('email')->toString()));
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna internal berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.form', compact('user'));
    }

    public function update(StoreUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        if ($user->is($request->user()) && $request->input('role') !== User::ROLE_ADMIN) {
            return back()->withInput()->withErrors([
                'role' => 'Anda tidak dapat menurunkan peran akun Administrator Anda sendiri.',
            ]);
        }

        if ($user->is($request->user()) && ! $request->boolean('is_active')) {
            return back()->withInput()->withErrors([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $data = [
            'name' => $request->string('name')->trim()->toString(),
            'email' => mb_strtolower(trim($request->string('email')->toString())),
            'role' => $request->string('role')->toString(),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->string('password')->toString();
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        Gate::authorize('delete', $user);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
