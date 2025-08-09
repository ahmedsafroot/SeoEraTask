<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;
use App\Http\Resources\PostResource;
use App\Repositories\PostRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
        $this->middleware('auth');
    }

    public function index(): View
    {
        $posts = $this->postRepository->all();
        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(PostStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $this->postRepository->create($data);
        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function show($id): View
    {
        $post = $this->postRepository->find($id);
        return view('admin.posts.show', compact('post'));
    }

    public function edit($id): View
    {
        $post = $this->postRepository->find($id);
        return view('admin.posts.edit', compact('post'));
    }

    public function update(PostUpdateRequest $request, $id): RedirectResponse
    {
        $this->postRepository->update($id, $request->validated());
        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $this->postRepository->delete($id);
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }
}
