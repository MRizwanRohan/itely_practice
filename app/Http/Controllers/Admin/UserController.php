<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Models\User;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct(protected UserService $userService)
    {
        $this->middleware(['auth', 'verified', 'role:Admin']);
    }

    public function index()
    {
        $users = $this->userService->list(request()->only(['search', 'page']), 15);

        return Inertia::render('Admin/Users/Index', [
            'users' => UserResource::collection($users),
            'filters' => request()->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    public function store(UserRequest $request)
    {
        $this->userService->store($request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => new UserResource($user),
        ]);
    }

    public function update(UserRequest $request, User $user)
    {
        $this->userService->update($user, $request->validated());

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->userService->destroy($user);

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
