<?php

namespace App\Support;

use App\Models\AuthToken;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Throwable;

class JwtToken
{
    public function issue(User $user): array
    {
        $ttl = config('api.jwt_ttl');
        $issuedAt = Carbon::now();
        $expiresAt = $issuedAt->copy()->addMinutes($ttl);
        $jti = (string) Str::uuid();

        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->getKey(),
            'jti' => $jti,
            'name' => $user->name,
            'email' => $user->email,
            'iat' => $issuedAt->timestamp,
            'exp' => $expiresAt->timestamp,
        ];

        AuthToken::query()->create([
            'jti' => $jti,
            'user_id' => $user->getKey(),
            'expires_at' => $expiresAt,
        ]);

        return [
            'token_type' => 'bearer',
            'access_token' => JWT::encode($payload, $this->secret(), 'HS256'),
            'expires_in' => $ttl * 60,
            'expires_at' => $expiresAt->toISOString(),
        ];
    }

    public function authenticate(string $token): ?AuthToken
    {
        try {
            $payload = JWT::decode($token, new Key($this->secret(), 'HS256'));
            $authToken = AuthToken::query()
                ->with('user')
                ->where('jti', $payload->jti ?? null)
                ->where('user_id', $payload->sub ?? null)
                ->first();

            if (! $authToken?->isUsable()) {
                return null;
            }

            return $authToken;
        } catch (Throwable) {
            return null;
        }
    }

    public function userFromToken(string $token): ?User
    {
        return $this->authenticate($token)?->user;
    }

    public function revoke(AuthToken $authToken): void
    {
        $authToken->revoke();
    }

    public function refresh(AuthToken $authToken): array
    {
        $user = $authToken->user;

        $this->revoke($authToken);

        return $this->issue($user);
    }

    private function secret(): string
    {
        $secret = (string) config('api.jwt_secret');

        if (str_starts_with($secret, 'base64:')) {
            return base64_decode(substr($secret, 7)) ?: $secret;
        }

        return $secret;
    }
}
