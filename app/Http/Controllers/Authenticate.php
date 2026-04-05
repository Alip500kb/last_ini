<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class Authenticate extends Controller
{
    public function signup(Request $request) {
        $valid = Validator::make($request->all(), [
            'username' => 'required|min:3|unique:users,username|max:36',
            'password' => 'required|min:6|max:20'
        ]);

        if ($valid->fails()) {
            return response()->json($valid->errors(),422);
        }

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password)
        ]);

        $user = User::where('username', $request->username)->first();
        return response()->json([
            'status' => 'berhasil',
            'token' => $user->createToken('signup')->plainTextToken
        ],201);
    }

    public function signin(Request $request) {
        $valid = Validator::make($request->all(), [
            'username' => 'required|min:3|max:36',
            'password' => 'required|min:6|max:20'
        ]);

        if ($valid->fails()) {
            return response()->json($valid->errors(),422);
        } elseif (!Auth::attempt($request->all())) {
            return response()->json([
                'status' => 'gagal',
                'message' => 'pengguna atau password salah'
            ],403);
        }
        $user = User::where('username', $request->username)->first();
        $user->tokens()->delete();
        return response()->json([
            'status' => 'berhasil',
            'token' => $user->createToken('signin')->plainTextToken
        ]);
    }
    
    public function signout(Request $request) {

        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => 'berhasil'],200);
    }
}
