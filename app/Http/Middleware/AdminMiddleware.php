<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('logged_in') || Session::get('user_role') !== 'admin') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login as admin.',
                ], 401);
            }
            return redirect('/admin/login')->with('error', 'Please login as admin to access this page.');
        }
        return $next($request);
    }
}