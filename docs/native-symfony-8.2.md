# Native Symfony 8.2 resource-server migration checklist

Use the released framework source and installed configuration reference before replacing any existing application security component. This is a migration plan, not an assertion that the hosts have migrated.

- Native `access_token` / `OidcTokenHandler` owns cryptographic verification. Preserve RS256, bounded token size, trusted HTTPS discovery/JWKS, exact issuer and issuer-specific key binding, safe redirects, cache and unknown-key refresh limits. Do not select arbitrary key URLs from token headers.
- Multi-issuer/audience support does not by itself prove exact consumer tuples. Test crossed issuer/audience/client/key combinations, wrong token types, missing/malformed claims, expiration and 300/301-second lifetimes. Home Assistant requires its own consumer, membership and explicit READ grant; never inherit global administrator roles.
- Evaluate `enforce_at_jwt_type` against actual Authentik signed JOSE headers; `uid` alone is not a proven access-token discriminator. If no mutually exclusive token-purpose contract exists, leave API disabled. No introspection in these hosts.
- When adopting native scope authorization, inspect the installed `UserBadge`/passport/token flow; preserve only verified scopes through the final badge. Test every read/write API operation and retain 401/403 semantics. Do not remove the old scope listener until equivalent enforcement is shown.
- Resolve existing local identities only; do not provision or link by email or uid. Preserve current signed group roles and local household checks on every request.
- Native RFC 9728 protected-resource metadata can supplement, not replace, `/.well-known/app-auth/v1`, which carries application-specific public mobile configuration. No new trust anchor or secret may be published.
- Native web OIDC is independent of bearer APIs and Flutter/HA authorization code and refresh. Registration's successful web flow does not certify access-token purpose or refresh revocation.
- Use trusted local HTTPS where existing shared-issuer/API trust policies require it; native browser loopback exceptions are not a blanket relaxation of API policies.

References: [Symfony access-token authentication](https://symfony.com/doc/8.2/security/access_token.html), [Symfony 8.2.0 handler source](https://github.com/symfony/symfony/blob/v8.2.0/src/Symfony/Component/Security/Http/AccessToken/Oidc/OidcTokenHandler.php). Keep public bundle interfaces stable until host migration proves a replacement.
