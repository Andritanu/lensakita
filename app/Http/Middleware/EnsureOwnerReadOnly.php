<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerReadOnly
{
    /**
     * Handle an incoming request.
     * Enforce strictly read-only access for Owner role.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // If user is Owner and attempts any state-mutating method
        if ($user && $user->role === 'Owner') {
            $mutatingMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];

            // Allow logout route for Owner
            if (in_array(strtoupper($request->method()), $mutatingMethods, true) && ! $request->routeIs('logout')) {
                abort(403, 'Aksi Manipulasi Ditolak: Hak akses akun Owner bersifat strictly Read-Only (hanya lihat). Penambahan, pengubahan, atau penghapusan data dilarang.');
            }
        }

        return $next($request);
    }
}

