<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogAdminAccess
{
    /**
     * Catat setiap akses admin ke log.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            Log::info('Admin akses route: '.$request->path(), [
                'user' => $user->email,
                'ip' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}
