# Symfony OAuth Resource Server Bundle

Provider-neutral Symfony API authentication and public application bootstrap contracts.

## Status

**Experimental package; not production-ready.** An opt-in public application bootstrap endpoint is provided, but no token authenticator, RFC 9728 metadata endpoint, or refresh endpoint is registered by this package. Use Symfony 8.2 native functionality for RFC 9728, and Authentik for OIDC/token refresh.

See [security architecture](docs/architecture.md).

## Contracts

- `ClientBootstrapProviderInterface` delegates non-sensitive application and mobile-client metadata to the host app.
- `BootstrapDocumentValidator` offers initial **structural** checks for the Nailpolishment-compatible `version: 1` format; it is not yet a complete URL/SSRF/host policy.
- `VerifiedAccessToken` is a post-validation data carrier, not a JWT parser.
- `ConsumerPolicyInterface` expresses extra per-API allowlist decisions after trusted token validation.

Prefer Symfony's native Security access token handler and (Symfony 8.2) resource metadata functionality for RFC 9728. OIDC Discovery and token refresh are performed by the external Authorization Server, not this bundle.

## Integration configuration

See [Web, API and Flutter client configuration](docs/configuration-and-redirects.md) for Authentik values, exact callback/redirect URI registration, and existing application ENV compatibility. No new web OIDC env variables are introduced by this bundle.

[Enable app bootstrap: /.well-known/app-auth/v1](docs/app-bootstrap.md)

## Development

`composer install`, then `vendor/bin/phpunit`. Real IdP security acceptance tests are still required.

## Consumer authorization policies

`Security\\ConfiguredConsumerPolicy` evaluates strict issuer/audience/allowlisted client/azp/scope policy **only after** a host validator has verified the token and resolved its client ID. See [consumer policies and integration boundaries](docs/consumer-policies.md). This does not yet replace a host application's existing token handler.

## Symfony 8.2 integration

Prefer native `access_token` and `OidcTokenHandler`. This bundle's shared policies supplement, never replace, verified signature/issuer/audience/time and token-purpose checks. Teatime, Nailpolishment Mobile and Nailpolishment Home Assistant explicitly use offline JWT-only validation with a 300-second maximum access-token lifetime. See [token validation strategy](docs/token-validation-strategy.md) and [native migration checklist](docs/native-symfony-8.2.md). Native scope authorization and RFC 9728 metadata do not replace local household policy or the public app bootstrap contract.
