<?php

/**
 * Editor Middleware
 * 
 * Middleware untuk mengontrol akses editor.
 * User dengan role 'admin' atau 'editor' yang bisa mengakses.
 * 
 * @package Education CMS
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EditorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Anda harus login sebagai editor atau admin.');
        }

        $user = auth()->user();

        // Check if user is active
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        // Check if user is admin or editor
        if (!$user->isAdmin() && !$user->isEditor()) {
            abort(403, 'Akses ditolak. Hanya editor dan administrator yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}

