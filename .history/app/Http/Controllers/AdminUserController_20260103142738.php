<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin.login');
    }

    public function index()
    {
        $currentRole = session('admin_role');
        $query = AdminUser::where('id', '!=', session('admin_id'));

        if ($currentRole === 'super_admin') {
            $query->where('role', 'admin');
        } elseif ($currentRole === 'admin') {
            $query->where('role', 'telecaller');
        }

        $users = $query->orderBy('created_at', 'desc')->get();
        return view('layout.pages.users', compact('users'));
    }

    public function store(Request $request)
    {
        try {
            $currentRole = session('admin_role');
            $allowedRoles = [];

            if ($currentRole === 'super_admin') {
                $allowedRoles = ['admin'];
            } elseif ($currentRole === 'admin') {
                $allowedRoles = ['telecaller'];
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:admin_users,email',
                'contact_no' => 'required|string|max:10|unique:admin_users,contact_no|regex:/^[0-9]{10}$/',
                'role' => 'required|in:' . implode(',', $allowedRoles),
                'password' => 'required|string|min:8|confirmed',
            ], [
                'contact_no.regex' => 'The contact number must be exactly 10 digits.',
                'password.confirmed' => 'The password confirmation does not match.',
                'role.in' => 'You are not authorized to create users with this role.',
            ]);

            // Check telecaller limit for admin creating telecaller
            if ($validated['role'] === 'telecaller' && $currentRole === 'admin') {
                $currentAdmin = AdminUser::find(session('admin_id'));
                $currentCount = $currentAdmin->telecallers()->count();
                $limit = $currentAdmin->getTelecallerLimit();

                if ($currentCount >= $limit) {
                    // Allow creation but show upgrade prompt
                    $user->upgrade_prompt = true;
                    $user->upgrade_message = "You have exceeded your current plan limit of {$limit} telecallers. Consider upgrading to Premium Plan 1 (up to 5 telecallers) or Premium Plan 2 (unlimited telecallers).";
                }
            }

            $user = new AdminUser();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->contact_no = $validated['contact_no'];
            $user->role = $validated['role'];
            $user->password = $validated['password'];  // Will be hashed by the model

            // Set created_by for admins and telecallers
            if ($currentRole === 'super_admin' && $validated['role'] === 'admin') {
                $user->created_by = session('admin_id');
            } elseif ($currentRole === 'admin' && $validated['role'] === 'telecaller') {
                $user->created_by = session('admin_id');
            }

            if ($user->save()) {
                $response = [
                    'success' => true,
                    'message' => 'User created successfully'
                ];

                if (isset($upgradePrompt) && $upgradePrompt) {
                    $response['upgrade_prompt'] = true;
                    $response['upgrade_message'] = $upgradeMessage;
                }

                return response()->json($response);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user'
            ], 500);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit(AdminUser $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, AdminUser $user)
    {
        try {
            $currentRole = session('admin_role');
            $allowedRoles = [];

            if ($currentRole === 'super_admin') {
                $allowedRoles = ['admin'];
            } elseif ($currentRole === 'admin') {
                $allowedRoles = ['telecaller'];
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('admin_users')->ignore($user->id)
                ],
                'contact_no' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('admin_users')->ignore($user->id)
                ],
                'role' => 'required|in:' . implode(',', $allowedRoles),
                'password' => 'nullable|string|min:8',
            ], [
                'role.in' => 'You are not authorized to assign this role.',
            ]);

            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->contact_no = $validated['contact_no'];
            $user->role = $validated['role'];

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];  // Password is hashed via the model's setPasswordAttribute
            }

            if ($user->save()) {
                return response()->json(['success' => true, 'message' => 'User updated successfully']);
            }

            return response()->json(['success' => false, 'message' => 'Failed to update user'], 500);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the user'
            ], 500);
        }
    }

    public function destroy(AdminUser $user)
    {
        try {
            // Prevent deleting self
            if ($user->id === session('admin_id')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account'
                ], 403);
            }

            if ($user->delete()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User deleted successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user'
            ], 500);
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the user'
            ], 500);
        }
    }
}
