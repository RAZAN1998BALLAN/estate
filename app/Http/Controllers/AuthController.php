<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
        $fields = $request->validated();
        if($request->hasFile('photo')){
            $fields['photo'] = $this->saveFile($request->file('photo'));
        }
        $user = User::create($fields);
        $token = $user->createToken('Register Token')->plainTextToken;
        return $this->success([
            'user' => UserResource::make($user),
            'token' => $token
        ]);
    }

    public function login(LoginRequest $request){
        if(Auth::attempt($request->validated())){
            $user = Auth::user();
            return $this->success([
                'user' => UserResource::make($user),
                'token' => $user->createToken('Login Token')->plainTextToken
            ]);
        }
        return $this->fail("wrong email or password",401);
    }
}
