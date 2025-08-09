<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function register(RegisterRequest $request) : JsonResponse
    {
        $user = $this->userRepository->create($request->validated());

        $token = JWTAuth::fromUser($user);
        return $this->respondCreated([
            'status'=>true,
            'message'=>'User Created Successfully',
            'data'=>
                [
                    'user'=>new UserResource($user),
                    'token'=>$token
                ]
        ]);

    }


}
