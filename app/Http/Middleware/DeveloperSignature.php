<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeveloperSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $response->headers->set('X-Software-Architect', 'Ichi');
        $response->headers->set('X-Project-Origin', 'GOWES-Core-Ichi');

        return $response;
    }
}
