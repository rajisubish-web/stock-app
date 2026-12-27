<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCompanyActive
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()->company->is_active, 403, 'Company account is inactive');

        return $next($request);
    }
}
