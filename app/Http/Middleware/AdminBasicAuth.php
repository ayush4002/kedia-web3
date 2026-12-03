<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the admin & CMS console via either:
 *   1. An active authenticated admin session (/admin/login), or
 *   2. Explicit HTTP Basic Auth credentials (for API / automated callers).
 * Credentials come from ADMIN_USER / ADMIN_PASSWORD in .env.
 * If no password is configured, the admin console is closed entirely.
 */
class AdminBasicAuth
{
    public static function sessionToken(string $user, string $password): string
    {
        return hash_hmac('sha256', $user . '|' . $password, (string) config('app.key', 'kedia-admin'));
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('app.admin.user');
        $password = (string) config('app.admin.password');

        if ($user === '' || $password === '') {
            abort(503, 'Admin access is not configured. Set ADMIN_USER and ADMIN_PASSWORD in .env.');
        }

        $expectedToken = self::sessionToken($user, $password);

        if (
            $request->hasSession()
            && $request->session()->get('admin_authenticated') === true
            && hash_equals($expectedToken, (string) $request->session()->get('admin_token', ''))
        ) {
            return $next($request);
        }

        $suppliedUser = $request->getUser();
        $suppliedPass = $request->getPassword();

        if ($suppliedUser !== null || $suppliedPass !== null) {
            $validUser = hash_equals($user, (string) $suppliedUser);
            $validPassword = hash_equals($password, (string) $suppliedPass);

            if ($validUser && $validPassword) {
                return $next($request);
            }

            return response('Authentication required.', 401, [
                'WWW-Authenticate' => 'Basic realm="Kedia Admin", charset="UTF-8"',
            ]);
        }

        if ($request->expectsJson() || $request->routeIs('admin.export.*')) {
            return response('Authentication required.', 401, [
                'WWW-Authenticate' => 'Basic realm="Kedia Admin", charset="UTF-8"',
            ]);
        }

        return redirect()->guest(route('admin.login'));
    }
}
