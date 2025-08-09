<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    public function all()
    {
        return User::latest()->paginate(10);
    }

    public function create(array $data): User
    {
        return User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'mobile_number' => $data['mobile_number'],
            'name' => $data['name']??$data['username'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function find($id): ?User
    {
        return User::findOrFail($id);
    }

    public function update($id, array $data): bool
    {
        $user = User::findOrFail($id);
        $updateData = [
            'username' => $data['username'],
            'email' => $data['email'],
            'mobile_number' => $data['mobile_number'],
            'name' => $data['name']??$data['username'],
        ];
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }
        return $user->update($updateData);
    }

    public function delete($id): bool
    {
        return User::findOrFail($id)->delete();
    }

}
