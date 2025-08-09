<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostStoreRequest;
use App\Http\Resources\PostResource;
use App\Repositories\PostRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }


    public function myPosts(Request $request) : JsonResponse
    {
        $posts = $this->postRepository->getUserPosts(auth()->id(), $request->query('per_page', 10));
        return $this->respondWithResourceCollection(PostResource::collection($posts));
    }

    public function othersPosts(Request $request) : JsonResponse
    {
        $posts = $this->postRepository->getOthersPosts(auth()->id(), $request->query('per_page', 10));
        return $this->respondWithResourceCollection(PostResource::collection($posts));
    }
    public function store(PostStoreRequest $request) : JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $post=$this->postRepository->create($data);
        return $this->respondWithResource(new PostResource($post), 'Post created successfully',201);
    }
}
