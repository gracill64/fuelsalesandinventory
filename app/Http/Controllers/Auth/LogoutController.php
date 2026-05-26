<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        if (Session::has('user_id')) {
            DB::table('activity_logs')->insert([
                'user_id'    => Session::get('user_id'),
                'action'     => 'logout',
                'model_type' => 'User',
                'model_id'   => Session::get('user_id'),
                'old_values' => null,
                'new_values' => json_encode([
                    'logged_out' => now()->toDateTimeString(),
                ]),
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);
        }

        $role = Session::get('user_role', 'staff');

        Session::flush();
        Session::invalidate();
        Session::regenerateToken();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Logged out successfully.',
                'redirect' => $role === 'admin' ? '/admin/login' : '/login',
            ]);
        }

        if ($role === 'admin') {
            return redirect('/admin/login')->with('message', 'You have been logged out.');
        }

        return redirect('/login')->with('message', 'You have been logged out.');
    }
}