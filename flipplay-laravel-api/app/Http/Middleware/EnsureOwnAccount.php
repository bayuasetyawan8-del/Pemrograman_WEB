<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->is($request->route('user'))) {
            return response()->json(['message' => 'Forbidden. Anda hanya boleh mengakses akun sendiri.'], 403);
        }

        return $next($request);
    }
}
