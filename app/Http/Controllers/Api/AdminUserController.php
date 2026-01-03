<?php

namespace App\Http\Controllers\Api;

use App\Helpers\JwtHelper;
use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

class AdminUserController extends Controller
{
    public function login(Request $request)
    {
        try {
            // Validation
            $request->validate([
                'login' => 'required',
                'password' => 'required'
            ]);

            // Find admin by email OR contact_no
            $admin = AdminUser::where('email', $request->login)
                ->orWhere('contact_no', $request->login)
                ->first();

            // Invalid user or password
            if (!$admin || !Hash::check($request->password, $admin->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Generate JWT token
            $token = JwtHelper::generateToken($admin);

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $token,
                'token_type' => 'Bearer',
                'admin_user' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'contact_no' => $admin->contact_no
                ]
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
