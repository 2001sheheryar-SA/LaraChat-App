<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\UserToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpFoundation\IpUtils;

/**
 * Custom, hand-rolled token authentication.
 *
 * 1. Reads AuthorizationKey or Authorization: Bearer header.
 * 2. Extracts plain text token.
 * 3. Looks up token hash in user_tokens table.
 * 4. Rejects with 401 if missing, unknown, or expired.
 * 5. Binds authenticated user to request and Auth manager.
 */
class IPAgent
{
    public function handle(Request $request, Closure $next): SymfonyResponse
    {
         $ip       = $request->ip();
        

        if (! IpUtils::checkIp($ip, '10.0.105.97')) {
            return Response::error('The IP agent is blocked for this company.', 403);
        }

       

        return $next($request);
    }
}
