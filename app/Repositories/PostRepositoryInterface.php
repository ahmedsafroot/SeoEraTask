<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostRepositoryInterface
{
    public function all();
    public function create(array $data): Post;
    public function find($id): ?Post;
    public function update($id, array $data): bool;
    public function delete($id): bool;
    public function getUserPosts(int $userId, int $perPage): LengthAwarePaginator;
    public function getOthersPosts(int $userId, int $perPage): LengthAwarePaginator;
    public function paginate(int $perPage): LengthAwarePaginator;
}
