<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;    
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    use ApiResponseTrait;

    // ================= REGISTER =================
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            return $this->error($validator->errors()->first(), 422);
        }
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $token = JWTAuth::fromUser($user);
        return $this->success([
            'user'  => $user,
            'token' => $token
        ], 'User registered successfully');
    }

    // ================= LOGIN =================
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if ($validator->fails()) {
            $firstError = $validator->errors()->first();
            return $this->error($firstError, 422);
        }
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return $this->error('User not exists with this email', 404);
        }
        if (!Hash::check($request->password, $user->password)) {
            return $this->error('Password is incorrect', 401);
        }
        $token = JWTAuth::fromUser($user);
        return $this->success([
            'user' => $user,
            'token' => $token
        ], 'Login successful');
    }


    public function update(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();
        $validator = Validator::make($request->all(), [
            'name'  => 'sometimes|required',
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            //'password' => 'nullable|min:6'
        ]);
        if ($validator->fails()) {
            return $this->error($validator->errors()->first(), 422);
        }
        if ($request->has('name')) {
            $user->name = $request->name;
        }
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        // if ($request->filled('password')) {
        //     $user->password = Hash::make($request->password);
        // }
        $user->save();
        return $this->success([
            'user' => $user
        ], 'User updated successfully');
    }

    public function profile(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
           return $this->success($user, 'User profile fetched successfully');

        } catch (\Exception $e) {
            return $this->error('Unauthorized', 401);
        }
    }

    // ================= GET USER =================
    public function getUsers()
    {
        $users = User::all();
        return $this->success($users, 'Users fetched successfully');
    }
    
    public function logout(Request $request)
    {
        try {
            $token = JWTAuth::getToken();
            if (!$token) {
                return $this->error('Token not provided', 400);
            }
            JWTAuth::invalidate($token);
            return $this->success([], 'Logged out successfully');
        } catch (\Exception $e) {
            return $this->error('Failed to logout', 403);
        }
    }
}