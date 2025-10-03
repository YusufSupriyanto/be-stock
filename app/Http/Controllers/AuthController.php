<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        try {

            $user = User::create([
                'nama_depan' => $request->nama_depan,
                'nama_belakang'  => $request->nama_belakang,
                'email'      => $request->email,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin'     => $request->jenis_kelamin,
                'role'       => $request->role ?? 'user',
                'password'   => Hash::make($request->password),
            ]);

            $token = JWTAuth::fromUser($user);


            return response()->json([
                'success'=>true,
                'message'=>'User created successfully',
                'data'=>[
                    'user'=>$user,
                    'token'=>$token
                ]
            ],201);
        }catch (\Exception $e){
            return response()->json([
                'success'=>false,
                'message'=>'Something went wrong',
                'errors'=>$e->getMessage()
            ], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        try {

            $credentials = $request->only('email', 'password');

            if (! $token = auth()->attempt($credentials)) {
                return response()->json(['error' => 'Invalid credentials'], 401);
            }

            return response()->json([
                'success'=>true,
                'message'=>'User login successfully',
                'data'=>[
                    'user'  => auth()->user(),
                    'token'=>$token
                ]
            ]);

        }catch (\Exception $e){
            return response()->json([
                'success'=>false,
                'message'=>'Something went wrong',
                'errors'=>$e->getMessage()
            ], 500);
        }
    }

    // Profile
    public function profile()
    {
        try {
            $user = auth()->user();
            return response()->json([
                'success'=>true,
                'message'=>'User retrieved successfully',
                'data'=>$user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success'=>false,
                'message'=>'Something went wrong',
                'errors'=>$e->getMessage()
            ], 500);
        }
    }

    //update
    public function updateProfile(Request $request)
    {
        try {
            $user = auth()->user();

            $request->validate([
                'nama_depan'     => 'nullable|string|max:100',
                'nama_belakang'  => 'nullable|string|max:100',
                'email'          => 'nullable|email|unique:users,email,' . $user->id,
                'tanggal_lahir'  => 'nullable|date',
                'jenis_kelamin'  => 'nullable|in:L,P',
                'password'       => 'nullable|min:6' // nullable biar bisa dikosongkan
            ]);

            // Update data
            $user->nama_depan    = $request->nama_depan ?? $user->nama_depan;
            $user->nama_belakang = $request->nama_belakang ?? $user->nama_belakang;
            $user->email         = $request->email ?? $user->email;
            $user->tanggal_lahir = $request->tanggal_lahir ?? $user->tanggal_lahir;
            $user->jenis_kelamin = $request->jenis_kelamin ?? $user->jenis_kelamin;

            // Update password hanya jika ada input
            if (!empty($request->password)) {
                $user->password = \Hash::make($request->password);
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data'    => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'errors'  => $e->getMessage()
            ], 500);
        }
    }

    // Logout
    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    // Refresh token
    public function refresh()
    {
        return response()->json([
            'token' => auth()->refresh()
        ]);
    }
}

