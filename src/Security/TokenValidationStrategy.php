<?php

declare(strict_types=1);

namespace Quantatheist\OAuthResourceServer\Security;

/** Local JWT access-token policy. The JWT case preserves the host integration API. */
enum TokenValidationStrategy: string
{
    case JWT = 'jwt';

    /**
     * Call ONLY after native signature, issuer, audience and time validation.
     * Authentik's access-token-only uid marker must not be added by custom
     * ID-token scope mappings. Verify this against the deployed provider.
     * Each access token has a maximum lifetime of five minutes. Refresh may
     * extend stale upstream authorization beyond that lifetime.
     *
     * @param array<string,mixed> $claims
     */
    public function assertAuthentikAccessToken(array $claims, string $expectedClient, int $now): void
    {
        if ($expectedClient === '' || ($claims['azp'] ?? null) !== $expectedClient
            || !is_string($claims['uid'] ?? null) || trim($claims['uid']) === ''
            || !is_string($claims['sub'] ?? null) || trim($claims['sub']) === ''
            || !is_string($claims['scope'] ?? null)
            || !is_int($claims['iat'] ?? null) || !is_int($claims['exp'] ?? null)
            || $claims['iat'] > $now || $claims['exp'] <= $now
            || $claims['iat'] >= $claims['exp']
            || (array_key_exists('nbf', $claims) && (!is_int($claims['nbf']) || $claims['nbf'] > $now))
            || ($claims['exp'] - $claims['iat'] > 300)
        ) {
            throw new \Symfony\Component\Security\Core\Exception\BadCredentialsException('Invalid credentials.');
        }
    }
}
