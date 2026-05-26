<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        if (Session::has('logged_in')) {
            $role = Session::get('user_role');
            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/staff/dashboard');
        }
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|min:2|max:100',
            'last_name'  => 'required|string|min:2|max:100',
            'email'      => 'required|email|max:180',
            'phone'      => 'nullable|string|min:10|max:20',
            'password'   => 'required|string|min:6|confirmed',
        ], [
            'first_name.required' => 'First name is required.',
            'first_name.min'      => 'First name must be at least 2 characters.',
            'last_name.required'  => 'Last name is required.',
            'last_name.min'       => 'Last name must be at least 2 characters.',
            'email.required'      => 'Email address is required.',
            'email.email'         => 'Please enter a valid email address.',
            'phone.min'           => 'Phone number must be at least 10 digits.',
            'password.required'   => 'Password is required.',
            'password.min'        => 'Password must be at least 6 characters.',
            'password.confirmed'  => 'Passwords do not match.',
        ]);
        // Check if email already exists (Query Builder)
        $exists = DB::table('users')
            ->where('email', $request->email)
            ->exists();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'An account with this email already exists.'
            ], 409);
        }
        // Insert new user (Query Builder, NO Eloquent)
        $userId = DB::table('users')->insertGetId([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'staff',
            'phone'      => $request->phone ?? null,
            'address'    => null,
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        // Log activity
        DB::table('activity_logs')->insert([
            'user_id'    => $userId,
            'action'     => 'registered',
            'model_type' => 'User',
            'model_id'   => $userId,
            'old_values' => null,
            'new_values' => json_encode([
                'email'      => $request->email,
                'registered' => now()->toDateTimeString(),
            ]),
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
        return response()->json([
            'success'  => true,
            'message'  => 'Account created successfully!',
            'redirect' => '/login',
        ], 201);
    }
}