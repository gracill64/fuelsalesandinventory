<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::has('logged_in') && Session::get('logged_in') === true) {
            $role = Session::get('user_role');
            if ($role === 'admin') {
                return redirect('/admin/dashboard');
            }
            if ($role === 'staff') {
                return redirect('/staff/dashboard');
            }
        }
        return $next($request);
    }
}