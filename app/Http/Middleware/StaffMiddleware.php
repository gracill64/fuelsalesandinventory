<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('logged_in') || Session::get('user_role') !== 'staff') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login as staff.',
                ], 401);
            }
            return redirect('/login')->with('error', 'Please login to access this page.');
        }
        return $next($request);
    }
}