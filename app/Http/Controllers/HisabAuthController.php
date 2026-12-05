<?php

namespace App\Http\Controllers;

use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Single sign-on for Hisab, the family finance app at finance.khandanilegacy.com. Hisab has no
 * passwords of its own: a signed-in family member gets a signed token (JWT, HS256, shared secret
 * HISAB_JWT_SECRET) in the `kl_auth` cookie on .khandanilegacy.com, which Hisab checks on every
 * request. Hisab sends people to open() whenever that cookie is missing or has expired.
 */
class HisabAuthController extends Controller
{
    public const COOKIE = 'kl_auth';

    private const HOURS = 12;

    /** Signed-in members only (auth middleware): set the cookie, then go back to Hisab. */
    public function open(Request $request)
    {
        $secret = (string) config('services.hisab.secret');
        if (strlen($secret) < 32) {
            Log::error('Hisab hand-off failed: services.hisab.secret is missing or shorter than 32 characters.');
            abort(503, 'Hisab is not available right now.');
        }
        $user = $request->user();
        $now = time();
        $token = self::jwt([
            'sub' => (string) $user->id,
            'name' => (string) $user->name,
            'email' => strtolower((string) $user->email),
            'iat' => $now,
            'exp' => $now + self::HOURS * 3600,
        ], $secret);

        // Hisab reads the token itself, so this one cookie must not be encrypted with this site's key.
        EncryptCookies::except([self::COOKIE]);

        return redirect()->away(self::target($request->query('redirect')))
            ->withCookie(cookie(self::COOKIE, $token, self::HOURS * 60, '/', self::domain(), true, true, false, 'lax'));
    }

    /**
     * Hisab's "Sign out" link. Signing out changes state, so it is confirmed with a POST to the
     * normal logout (which also clears the Hisab cookie). Signed out already: just clear it.
     */
    public function logout(Request $request)
    {
        if (! $request->user()) {
            return redirect('/')->withCookie(self::forget());
        }

        return view('hisab-logout');
    }

    /** The expired cookie that removes Hisab's sign-in (used by the normal logout too). */
    public static function forget(): Cookie
    {
        return cookie()->forget(self::COOKIE, '/', self::domain());
    }

    private static function domain(): string
    {
        return (string) config('services.hisab.cookie_domain', '.khandanilegacy.com');
    }

    /** Only back to Hisab itself; anything else (or nothing) goes to Hisab's home page. */
    private static function target(mixed $url): string
    {
        $base = rtrim((string) config('services.hisab.url', 'https://finance.khandanilegacy.com'), '/');

        return is_string($url) && ($url === $base || str_starts_with($url, $base.'/')) ? $url : $base.'/';
    }

    private static function b64(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    private static function jwt(array $claims, string $secret): string
    {
        $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR;
        $signing = self::b64(json_encode(['alg' => 'HS256', 'typ' => 'JWT'], $flags)).'.'.self::b64(json_encode($claims, $flags));

        return $signing.'.'.self::b64(hash_hmac('sha256', $signing, $secret, true));
    }
}
