<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login dan adalah admin
        if (!Auth::check() || !session('is_admin')) {
            return redirect('/login');
        }

        return $next($request);
    }
}