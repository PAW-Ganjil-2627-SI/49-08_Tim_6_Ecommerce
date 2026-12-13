<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;


class LogRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        Log::info('Fitur-A request', [
            'method' => $request->method(),
            'path'   => '/'.ltrim($request->path(), '/'),
            'status' => $response->getStatusCode(),
            'ip'     => $request->ip(),
        ]);

        return $response;
    }
}