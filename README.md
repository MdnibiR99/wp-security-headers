# WP Security Headers

A tiny must-use (mu-plugin) for WordPress that adds a sensible baseline of HTTP security headers to every response. One file, no settings page, no database writes.

Built by [Spider Infotech Services](https://spiderits.com).

## Headers sent

| Header | Value |
|---|---|
| X-Content-Type-Options | nosniff |
| X-Frame-Options | SAMEORIGIN |
| Referrer-Policy | strict-origin-when-cross-origin |
| Permissions-Policy | camera=(), microphone=(), geolocation=() |
| Strict-Transport-Security | Only when enabled (see below) and the request is HTTPS |

It also removes the `X-Powered-By` header so the PHP version is not advertised.

## Install

1. Download `wp-security-headers.php`.
2. Upload it to `wp-content/mu-plugins/` (create the folder if it does not exist).
3. Must-use plugins load automatically; there is nothing to activate.

## Optional settings

Add these to `wp-config.php` above the line that says "That's all, stop editing!":

```php
define( 'WPSH_ENABLE_HSTS', true );          // send Strict-Transport-Security (HTTPS sites only)
define( 'WPSH_HSTS_MAX_AGE', 31536000 );     // seconds; default is one year
define( 'WPSH_PERMISSIONS_POLICY', 'camera=(), microphone=(), geolocation=()' );
```

HSTS is off by default on purpose. Once a browser has seen it, it refuses plain HTTP for the whole period, so enable it only when your whole site and all subdomains you care about work over HTTPS.

## Verify

```bash
curl -sI https://your-site.example | grep -iE "x-content-type|x-frame|referrer-policy|permissions-policy|strict-transport"
```

## Notes

- A Content-Security-Policy is deliberately not included: a correct policy depends on your theme, plugins and third-party scripts, and a wrong one breaks sites. Add one after testing.
- Headers set by your server, CDN or another plugin may duplicate or override these. Check the live response.
- Always test on staging first.

## License

MIT. See [LICENSE](LICENSE).
