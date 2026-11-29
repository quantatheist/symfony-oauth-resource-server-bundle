# OAuth Resource Server architecture

**This bundle provides policy contracts and an opt-in public bootstrap controller, not a JWT authenticator.**

## Standards-first responsibilities

- Symfony Security `access_token` owns bearer authentication.
- Symfony's native OIDC JWT handler validates accepted signatures, issuer, audiences and lifetime; on Symfony 8.2, evaluate `enforce_at_jwt_type` for RFC 9068 access-token profiles.
- Symfony 8.2 native RFC 9728 protected-resource metadata should be preferred over custom metadata implementations.
- App-specific client bootstrap is **separate** from RFC 9728 resource metadata and the IdP's OIDC discovery (RFC 8414 / OpenID Connect Discovery).
- A bootstrap document must not authorize new trust anchors, redirect origins or algorithms. Mobile client IDs and scopes are explicitly configured rather than inferred from a confidential Symfony web client.
- Authentication policy must require a proven access-token purpose. Where issuer token formats overlap, require an independently proven token-purpose contract or reject the token. These project hosts explicitly use JWT-only validation.
- No token issuance, OAuth authorization server, refresh-token endpoint, JWKS cryptography, or user entities in this bundle.
- Multiple issuers and API consumers must have unambiguous allowlists; never trust unverified `kid`, `iss`, `azp`, `jku` or `x5u` to select arbitrary remote keys.
- Local JWT validation only; no online validation strategy or longer-lifetime exception.

## Current and planned work

The optional bootstrap controller and consumer policy exist. Host-specific trust and URL constraints remain the host's responsibility. The next steps are native Symfony 8.2 integration and real Authentik acceptance; see [migration checklist](native-symfony-8.2.md).

The Flutter package exchanges authorization codes, stores refresh tokens and refreshes directly against the trusted OIDC provider. The API never receives refresh tokens.
