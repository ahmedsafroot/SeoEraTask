<?php

namespace App\Repositories;

use App\Models\Post;

interface PostRepositoryInterface
{
    public function all();
    public function create(array $data): Post;
    public function find($id): ?Post;
    public function update($id, array $data): bool;
    public function delete($id): bool;
}
