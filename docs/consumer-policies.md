# Reusable API consumer authorization policy

`ConfiguredConsumerPolicy` is an implementation of `ConsumerPolicyInterface` for applications with multiple **already validated** OAuth clients.

Example profiles:

```php
$policy = new ConfiguredConsumerPolicy([
    'mobile' => [
        'issuer' => 'https://auth.example/',
        'audience' => 'urn:inventory-api',
        'client_ids' => ['my-mobile-public-client-id'],
        'scopes' => ['inventory:read'],
    ],
]);
```

The policy demands exact issuer, target audience, allowlisted OAuth client, mandatory `client_id == azp` and all configured required scopes. The application chooses read/write requirements per HTTP operation and retains its household/object authorization.

**Critical trust boundary:** `VerifiedAccessToken` carries *already validated* claims, including `client_id`. Do not create it from an unverified JWT decode, user input, or unverified token introspection. Host Symfony Security must first verify the JWT's algorithm, signature, issuer, audience, lifetime and access-token purpose, and must establish a trustworthy `client_id` (for these JWT-only hosts, normalize verified `azp` only after establishing token purpose; reject conflicting signed client claims). This library **does not** implement any of those checks yet. A matching policy is not sufficient evidence of token authenticity or revocation.

- Teatime uses local RS256 JWT verification and a maximum 300-second lifetime. Preserve trusted discovery, issuer/client binding, signed scopes and token-purpose checks; no online introspection.
- Nailpolishment's Mobile and Home Assistant use separate issuer/audience/consumer profiles. Preserve the Authentik access-token-purpose check and its existing consumer separation; both consumers use JWT-only mode and require separately proven token purpose.
- Registration has no bearer API and should not install this bundle.
- The common bootstrap is exposed by explicit route import at `/.well-known/app-auth/v1`. Legacy `/.well-known/teatime` and `/.well-known/nailpolishment` remain application-controlled compatibility aliases until all Flutter versions migrate.

No new token issuer, client secret, provider registration, OAuth login/refresh, database user, or household rules are introduced. Use native Symfony access-token authentication to bind the authenticated user once a secure handler integration is provided.

**Status:** this bundle supplies policy code and tests, not a production token handler.
