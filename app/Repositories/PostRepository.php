<?php

namespace App\Repositories;

use App\Models\Post;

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
}
