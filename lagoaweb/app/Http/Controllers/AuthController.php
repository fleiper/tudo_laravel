<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
public function signup(Request $request)
{
    $request->validate([
        'name' => 'required',
        'username' => 'required|unique:users',
        'email' => 'required|email|unique:users',
        'equipe' => 'required',
        'role' => 'required|in:gerente,desenvolvedor,designer',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'equipe' => $request->equipe,
        'role' => $request->role,
        'password' => Hash::make($request->password)
    ]);

    return response()->json([
        'message' => 'Usuário cadastrado com sucesso'
    ], 201);
}
    // LOGIN
    public function login(Request $request)
    {


    $credentials = $request->only('username', 'password');

    dd($credentials);

        try{

            if(!$token = JWTAuth::attempt($credentials)){

                return response()->json([
                    'message' => 'Login inválido'
                ],401);

            }

        }catch(JWTException $e){

            return response()->json([
                'message'=>'Erro ao gerar token'
            ],500);

        }

        $user = Auth::user();

        return response()->json([

            'token'=>$token,
            'role'=>$user->role,
            'equipe'=>$user->equipe

        ],200);

    }


    // LOGOUT
    public function logout()
    {

        try{

            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message'=>'Logout efetuado'
            ]);

        }catch(JWTException $e){

            return response()->json([
                'message'=>'Token inválido'
            ],401);

        }

    }

}