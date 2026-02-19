<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ApiResponse;

class CheckApiKey
{
    use ApiResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $validApiKey = env('API_KEY');
        $clientApiKey = $request->header('x-api-key');
        if ($clientApiKey !== $validApiKey) {
            return $this->error('Unauthorized: Invalid API Key', 401);
        }

        return $next($request);
    }
}
