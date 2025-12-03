<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah user sudah login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Cek apakah user memiliki role yang sesuai
        if (!$request->user()->hasRole($role)) {
            // Redirect ke dashboard yang sesuai dengan role user
            $user = $request->user();

            if ($user->role && $user->role->name === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            if ($user->role && $user->role->name === 'customer') {
                return redirect()->route('customer.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }

            // Jika tidak ada role yang cocok
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
