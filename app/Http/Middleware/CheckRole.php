<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role !== $role) {
        // Jika user biasa coba masuk admin, kembalikan ke dashboard user
        if (Auth::user()->role === 'user') {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
        }
        // Jika admin coba masuk user area, kembalikan ke dashboard admin
        return redirect()->route('admin.dashboard');
    }

    return $next($request);
}
}