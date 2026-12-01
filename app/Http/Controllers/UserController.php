<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TFA8 — Resource controller for user accounts (the people who can log in).
 *
 * Registered with a single line in routes/web.php:
 *     Route::resource('users', UserController::class);
 *
 * Passwords are never hashed by hand here: the User model casts
 * 'password' => 'hashed', Laravel's default, so it is stored with bcrypt.
 */
class UserController extends Controller
{
    /**
     * GET /users — list users (with search and pagination).
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $users = User::query()
            ->search($search)
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    /**
     * GET /users/create — show the empty form.
     */
    public function create(): View
    {
        return view('users.create', ['user' => new User]);
    }

    /**
     * POST /users — validate (StoreUserRequest) and create the account.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        return redirect()->route('users.show', $user)
            ->with('status', 'User added.');
    }

    /**
     * GET /users/{user} — show one user.
     */
    public function show(User $user): View
    {
        return view('users.show', compact('user'));
    }

    /**
     * GET /users/{user}/edit — show the form pre-filled.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * PUT/PATCH /users/{user} — validate (UpdateUserRequest) and save changes.
     * A blank password field keeps the current password.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.show', $user)
            ->with('status', 'Changes saved.');
    }

    /**
     * DELETE /users/{user} — delete the account (but never your own).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'You can’t delete the account you’re logged in with.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('status', 'User deleted.');
    }
}
