<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * 32x2B:SW55ZWN0YSBjYWJlY2VyYXMgZGUgc2VndXJpZGFkIEhUVFAgZXN0w6FuZGFyIGRlIHByb3RlY2Npw7NuIChPV0FTUCk=
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 32x2B:UHJldmVuaXIgQ2xpY2tqYWNraW5n
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // 32x2B:UHJldmVuaXIgTUlNRS1UeXBlIFNuaWZmaW5n
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // 32x2B:UG9sw610aWNhIGRlIFJlZmVyZW5jaWEgU2VndXJh
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // 32x2B:UmVzdHJpbmdpciBwZXJtaXNvcyBkZSBBUElzIGRlIGhhcmR3YXJlIGlubmVjZXNhcmlhcw==
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');

        // 32x2B:UHJvdGVjY2nDs24gY29udHJhIFhTUyByZWZsZWphZG8gZW4gbmF2ZWdhZG9yZXMgaGVyZWRhZG9z
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // 32x2B:SFNUUyAoSFRUUCBTdHJpY3QgVHJhbnNwb3J0IFNlY3VyaXR5KSBjdWFuZG8gc2Ugc2lydmUgYmFqbyBIVFRQUw==
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        return $response;
    }
}
