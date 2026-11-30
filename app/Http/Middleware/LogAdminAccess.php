<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Contoh middleware sederhana: catat akses admin ke log
        if (auth()->check()) {
            \Illuminate\Support\Facades\Log::info('Admin akses route: '.$request->path(), [
                'user' => auth()->user()->email,
                'ip' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}