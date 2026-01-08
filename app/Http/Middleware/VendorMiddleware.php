<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        if (session()->get('vendorLogin')) {
            return $next($request);
        }
        abort(404);
    }
}
