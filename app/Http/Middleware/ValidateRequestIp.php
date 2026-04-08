<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class ValidateRequestIp
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $whitelistIp = [
            '127.0.0.1',
            '206.189.43.14/32',
            '202.152.138.78/32',
            '111.119.219.131/32',
        ];

        throw_if(
            IpUtils::checkIp($request->ip(), $whitelistIp) === false,
            new Exception('Invalid IP Address')
        );

        return $next($request);
    }
}
