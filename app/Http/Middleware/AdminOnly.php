<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $member = $request->user();

        if (! $member || $member->role !== 'admin' || ! $member->tokenCan('admin')) {
            abort(403, 'Forbidden');
        }

        return $next($request);
    }
}
