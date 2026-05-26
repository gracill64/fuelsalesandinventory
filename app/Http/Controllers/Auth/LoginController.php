<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('user_id') && Session::get('user_role') === 'staff') {
            return redirect('/staff/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|max:180',
            'password' => 'required|string|min:6',
        ], [
            'email.required'    => 'Email address is required.',
            'email.email'       => 'Please enter a valid email address.',
            'email.max'         => 'Email must not exceed 180 characters.',
            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 6 characters.',
        ]);

        $user = DB::table('users')
            ->where('email', $request->email)
            ->where('role', 'staff')
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been deactivated. Please contact the administrator.'
            ], 403);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.'
            ], 401);
        }

        Session::flush();
        Session::regenerate();
        Session::put('user_id', $user->id);
        Session::put('user_first_name', $user->first_name);
        Session::put('user_last_name', $user->last_name);
        Session::put('user_email', $user->email);
        Session::put('user_role', $user->role);
        Session::put('user_full_name', $user->first_name . ' ' . $user->last_name);
        Session::put('logged_in', true);

        if ($request->remember) {
            Session::put('remember_me', true);
        }

        DB::table('activity_logs')->insert([
            'user_id'    => $user->id,
            'action'     => 'login',
            'model_type' => 'User',
            'model_id'   => $user->id,
            'old_values' => null,
            'new_values' => json_encode([
                'email'     => $user->email,
                'logged_in' => now()->toDateTimeString(),
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Login successful!',
            'redirect' => '/staff/dashboard',
            'user'     => [
                'id'   => $user->id,
                'name' => $user->first_name . ' ' . $user->last_name,
                'role' => $user->role,
            ]
        ], 200);
    }
}