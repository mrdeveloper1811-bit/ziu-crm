<?php

namespace App\Http\Controllers;

use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    //

    public function login(Request $request)
    {
        try {
            $request->validate([
                'login' => 'required',
                'password' => 'required',
            ]);

            try {
                $admin = AdminUser::where('email', $request->login)
                    ->orWhere('contact_no', $request->login)
                    ->firstOrFail();
            } catch (\Illuminate\Database\QueryException $e) {
                \Log::error('Database connection error during login: ' . $e->getMessage());
                return back()->with('error', 'Unable to connect to the database. Please try again later.');
            } catch (\Exception $e) {
                \Log::error('Error fetching admin user: ' . $e->getMessage());
                return back()->with('error', 'An error occurred while processing your request.');
            }

            if (!Hash::check($request->password, $admin->password)) {
                return back()->with('error', 'Invalid login credentials');
            }

            try {
                $request->session()->regenerate();
                session([
                    'admin_id' => $admin->id,
                    'admin_name' => $admin->name,
                    'admin_role' => $admin->role,
                    'admin_contact_no' => $admin->contact_no,
                    'admin_email' => $admin->email,
                    'admin_created_at' => $admin->created_at
                ]);

                return redirect()->route('dashboard');
            } catch (\Exception $e) {
                \Log::error('Session error during login: ' . $e->getMessage());
                return back()->with('error', 'An error occurred while setting up your session. Please try again.');
            }
        } catch (\Exception $e) {
            \Log::error('Unexpected error during login: ' . $e->getMessage());
            return back()->with('error', 'An unexpected error occurred. Please try again later.');
        }
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully');
    }
}
