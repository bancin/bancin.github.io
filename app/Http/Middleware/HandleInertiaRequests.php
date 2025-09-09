<?php

/**
 * Handle Inertia Requests Middleware
 * 
 * Middleware untuk menangani request Inertia.js jika digunakan.
 * Saat ini hanya placeholder untuk kompatibilitas.
 * 
 * @package Education CMS
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleInertiaRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Placeholder untuk Inertia.js handling
        // Jika menggunakan Inertia.js, implementasi akan ditambahkan di sini
        
        return $next($request);
    }
}

