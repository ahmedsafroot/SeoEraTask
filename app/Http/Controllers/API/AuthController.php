<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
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

    public function login(LoginRequest $request) : JsonResponse
    {

        $user = User::where('mobile_number', $request->mobile_number)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->respondUnAuthorized('Invalid Credentials');
        }

        $token = JWTAuth::fromUser($user);
        return $this->apiResponse([
            'status'=>true,
            'message'=>'User Created Successfully',
            'data'=>
                [
                    'user'=>new UserResource($user),
                    'token'=>$token
                ]
        ]);
    }

    public function logout() : JsonResponse
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            return $this->respondInternalError();
        }
        return $this->respondSuccess('Successfully logged out');
    }


}
