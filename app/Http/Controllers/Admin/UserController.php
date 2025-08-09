<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(): View
    {
        $users = $this->userRepository->all();
        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(UserStoreRequest $request): RedirectResponse
    {
        $this->userRepository->create($request->validated());
        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function show($id): View
    {
        $user = $this->userRepository->find($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id): View
    {
        $user = $this->userRepository->find($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserUpdateRequest $request, $id): RedirectResponse
    {
        $this->userRepository->update($id, $request->validated());
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $this->userRepository->delete($id);
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
