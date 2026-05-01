<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
	public function register(Request $request)
	{
		// validation
		$request->validate([
			'name' => 'required',
			'email' => 'required|email|unique:users',
			'password' => 'required|min:6'
		]);

		// create user in the database
		$user = User::create([
			'name' => $request->name,
			'email' => $request->email,
			'password' => Hash::make($request->password), // encrypt password 
		]);

		// return response to the client 
		return response()->json([
			'message' => 'user registered successfully!',
			'user' => $user,
		], 200);
	}

	public function login(Request $request)
	{
		// validation
		$request->validate([
			'email' => 'required|email',
			'password' => 'required'
		]);

		if (!Auth::attempt($request->only('email', 'password'))) { 
			// -> find user with matching email
			// -> verifies the password
			return response()->json([
				'message' => 'credential is invalid!',
			], 401);
		}

		$token = Auth::user()->createToken('lara-blog-api')->plainTextToken;

		return response()->json([
			'message' => 'user logged in successfully!',
			'data' => Auth::user(),
			'token' => $token
		], 200);
	}

	public function logout()
	{
		if (Auth::check()) {
			$user = Auth::user();
			$user->tokens()->delete();
		}

		return response()->json([
			'message' => 'user logged out successfully!'
		], 200);
	}
}
