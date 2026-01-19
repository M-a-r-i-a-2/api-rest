<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $user = User::where('username', $request->username)->first();

    if (!$user) {
        return response()->json([
            'mensaje' => 'Usuario no encontrado'
        ], 404);
    }

    if (!password_verify($request->password, $user->password)) {
        return response()->json([
            'mensaje' => 'Contraseña incorrecta'
        ], 401);
    }

    $token = JWTAuth::fromUser($user);

    return response()->json([
        'mensaje' => 'Acceso correcto',
        'token' => $token
    ]);

    
    }
}