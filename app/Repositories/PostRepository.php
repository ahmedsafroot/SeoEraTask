<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository implements PostRepositoryInterface
{
    public function all()
    {
        return Post::latest()->paginate(10);
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function find($id): ?Post
    {
        return Post::findOrFail($id);
    }

    public function update($id, array $data): bool
    {
        return Post::findOrFail($id)->update($data);
    }

    public function delete($id): bool
    {
        return Post::findOrFail($id)->delete();
    }
    public function getUserPosts(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Post::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getOthersPosts(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Post::where('user_id', '!=', $userId)
            ->select('id', 'title', 'description', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function paginate(int $perPage): LengthAwarePaginator
    {
        return Post::orderBy('created_at', 'desc')->paginate($perPage);
    }
}
