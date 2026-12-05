<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Lets the Selfcare site check a family-tree login. Every family member with a
 * tree login can sign in to Selfcare with the same email and password.
 *
 * Only the Selfcare server may call verify(): it must send the shared secret in the
 * X-Selfcare-Secret header. The password is checked here and never stored by Selfcare.
 *
 * open() is the single sign-on hand-off: a signed-in family member is sent to Selfcare
 * with a short-lived token signed with the shared secret, so they do not sign in twice.
 */
class SelfcareAuthController extends Controller
{
    public const SELFCARE_URL = 'https://selfcare.khandanilegacy.com';
    private const TOKEN_SECONDS = 120;

    public function verify(Request $request): JsonResponse
    {
        $secret = (string) config('services.selfcare.secret');
        $given = (string) $request->header('X-Selfcare-Secret', '');

        if ($secret === '' || ! hash_equals($secret, $given)) {
            return response()->json(['ok' => false, 'error' => 'forbidden'], 403);
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $email = strtolower(trim($data['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['ok' => false, 'error' => 'invalid'], 401);
        }

        return response()->json([
            'ok' => true,
            'email' => strtolower($user->email),
            'name' => $user->name,
        ]);
    }

    /**
     * Signed-in family members only (route has the auth middleware).
     * Redirects to Selfcare with a token: base64url(payload) . '.' . HMAC-SHA256(payload).
     */
    public function open(Request $request)
    {
        $secret = (string) config('services.selfcare.secret');
        if ($secret === '') {
            Log::error('Selfcare hand-off failed: services.selfcare.secret is not set.');
            abort(503, 'Selfcare is not available right now.');
        }

        $payload = json_encode([
            'e' => strtolower((string) $request->user()->email),
            'x' => time() + self::TOKEN_SECONDS,
        ]);
        $encoded = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        $token = $encoded.'.'.hash_hmac('sha256', $encoded, $secret);

        return redirect()->away(self::SELFCARE_URL.'/api/auth.php?action=sso&token='.$token);
    }
}
