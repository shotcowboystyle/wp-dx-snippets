# WordPress Quality of Life Developer Snippet Packages

Monorepo of WordPress Composer packages (`shotcowboystyle/*`). A personal
toolkit: nothing is published to Packagist. Projects pull in the packages they
need from a local clone (see [Using a package in a project](#using-a-package-in-a-project)).

> **No support.** Public so anyone can borrow from it. Issues and pull requests
> are not accepted; fork freely under the [GPL-2.0-or-later](LICENSE).

Open review findings: [REVIEW.md](REVIEW.md).

## Setup

```bash
mise trust && mise install   # node, pnpm, php 8.3, composer, linters
pnpm install                 # turbo, lefthook, cspell, fallow, jscpd, …
composer install             # PHP QA tools + every package, linked by path
```

## Everyday commands

| Command | What it does |
| --- | --- |
| `pnpm test` | phpunit in every package (turbo, cached) |
| `pnpm test:js` | node-based JS tests where a package has them |
| `pnpm lint` / `pnpm format:check` | phpcs (WPCS + PHPCompatibility) per package |
| `pnpm analyse` | PHPStan level 5 across all packages (baseline in `.config`) |
| `pnpm deadcode` | PHPStan + shipmonk dead-code-detector (report) |
| `pnpm complexity` | phpmd size/complexity rules (report) |
| `pnpm dupes` | jscpd over PHP, JS and CSS (report) |
| `pnpm fallow` | JS/CSS dead-code gate; `pnpm fallow:report` adds health + dupes |
| `pnpm check:namespaces` | every PSR-4 namespace/import resolves, no PHP needed |
| `pnpm deps:report` | internal-dependency map, grouped by depth |
| `pnpm spellcheck` / `lint:md` / `lint:yaml` / `lint:actions` / `secrets` | hygiene |

Scope any turbo task to one package: `pnpm turbo run test --filter=@shotcowboystyle/wp-money`.

## How the workspace fits together

- `composer.json` in each package is the source of truth.
  `pnpm workspace:sync` regenerates each package's private `package.json`
  (turbo task wrappers + `workspace:*` links mirroring composer `require`)
  and its `../*` path repository. CI fails if they drift.
- Internal requirements resolve to sibling directories (symlinked) at
  `dev-main` on any branch, so a change in `wp-countries` is live in
  `wp-ipinfo` immediately.
- Hooks (lefthook): `php -l` + phpcs for touched packages, namespace check,
  cspell, markdownlint, yamllint, oxfmt, betterleaks; commitlint on messages.

## Using a package in a project

Clone this repo once (e.g. next to your projects), then add a Composer path
repository to the project and require only what it needs:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "../wp-dx-snippets/packages/*",
      "options": { "symlink": false }
    }
  ],
  "require": {
    "shotcowboystyle/wp-register-emails": "dev-main"
  },
  "minimum-stability": "dev",
  "prefer-stable": true
}
```

- The wildcard exposes every package; Composer installs the required ones plus
  their internal dependencies from the same clone.
- `symlink: false` copies files into `vendor/`, so the project does not break
  if the clone moves. Drop it to edit a package live from the project.
- Update: `git pull` in the clone, then `composer update shotcowboystyle/*`
  in the project.
- CI or deploy that runs `composer install` needs the clone at the same
  relative path; otherwise ship the built `vendor/` (or a plugin zip).
- Keep the clone on `main`: path packages take their version from the clone's
  branch, and internal requirements are `dev-main`.
- `minimum-stability: dev` is required because those internal `dev-main`
  requirements are transitive; `prefer-stable` keeps third-party deps stable.
- Plugins: `composer install --no-dev` inside the plugin before zipping —
  `vendor/` is not committed.

## Examples

`examples/` holds plugins that consume the packages. They are in the pnpm
workspace and get PHPStan, phpmd and phpcs like everything else, and use the
same `../../packages/*` path repository a project would. They stay out of
`pnpm deps:report`.

- [`register-custom-columns-plugin`](examples/register-custom-columns-plugin): using wp-register-columns (and wp-edd-registrars for EDD tables) in your own plugin.

## Packages

| Package | Kind | Description |
| --- | --- | --- |
| [`ipinfo-plugin`](packages/ipinfo-plugin) | plugin | Demonstration WordPress plugin showing IPInfo.io library integration |
| [`ipqualityscore-plugin`](packages/ipqualityscore-plugin) | plugin | Demonstration WordPress plugin showing IPQualityScore.com library integration |
| [`proxycheck-plugin`](packages/proxycheck-plugin) | plugin | Demonstration WordPress plugin showing ProxyCheck.io library integration |
| [`wp-abuseipdb`](packages/wp-abuseipdb) | library | A PHP library for integrating with the AbuseIPDB Check API in WordPress, providing community-sourced IP abuse confidence scores (0-100) and report counts. Free tier supports ~1k checks/day. Built around WordPress's HTTP API with transient caching. |
| [`wp-accept-language-utils`](packages/wp-accept-language-utils) | library | A lean WordPress utility for parsing and working with HTTP Accept-Language headers |
| [`wp-array-utils`](packages/wp-array-utils) | library | Essential array operations for WordPress development - lean, focused, and practical |
| [`wp-breadcrumbs`](packages/wp-breadcrumbs) | library | A lightweight fluent builder for generating accessible HTML breadcrumb navigation with Schema.org microdata, ARIA attributes, and WordPress admin support. |
| [`wp-composer-assets`](packages/wp-composer-assets) | library | Simple WordPress asset loading for Composer libraries with zero configuration |
| [`wp-conditions`](packages/wp-conditions) | library | A flexible conditions/rules engine for WordPress with admin UI, REST API search, and extensible condition types. |
| [`wp-countries`](packages/wp-countries) | library | A lightweight WordPress library for working with country codes and names with translation support. |
| [`wp-date-utils`](packages/wp-date-utils) | library | Dates for reporting: UTC ranges, presets, chart buckets and relative phrasing, plus the site timezone and formats. |
| [`wp-edd-registrars`](packages/wp-edd-registrars) | library | Registration helpers for Easy Digital Downloads: admin columns, download fields, email tags, exporters, export columns, customer stats, log views and recount tools. |
| [`wp-email-utils`](packages/wp-email-utils) | library | An immutable value object for working with email addresses in WordPress — parsing, validation, transformation, classification and analysis. |
| [`wp-encryption-utils`](packages/wp-encryption-utils) | library | A simple utility library for encrypting and decrypting WordPress data including options, settings, meta, and transients. |
| [`wp-faker`](packages/wp-faker) | library | A lightweight WordPress library for generating fake data for seeding and testing |
| [`wp-field-kit`](packages/wp-field-kit) | library | One field engine — type registry, accessible renderers, sanitizers, conditional logic and REST search — shared by the wp-register-*-fields libraries. |
| [`wp-file-utils`](packages/wp-file-utils) | library | Path containment, MIME types and filename helpers for WordPress plugins that serve files. |
| [`wp-format-utils`](packages/wp-format-utils) | library | Formatting for people to read: bytes, durations, file kinds, compact numbers, text and booleans. |
| [`wp-generate-utils`](packages/wp-generate-utils) | library | Licence keys, discount codes, references, slugs and UUIDs. |
| [`wp-google-address-validation`](packages/wp-google-address-validation) | library | A PHP library for integrating with the Google Address Validation API in WordPress, providing comprehensive address validation, standardization, and verification. Features WordPress transient caching and WP_Error support. |
| [`wp-google-address-validation-plugin`](packages/wp-google-address-validation-plugin) | plugin | Demonstration WordPress plugin showing Google Address Validation API library integration |
| [`wp-google-geocoding`](packages/wp-google-geocoding) | library | A PHP library for integrating with the Google Geocoding API in WordPress, providing address to coordinate conversion and structured address information. Features WordPress transient caching and WP_Error support. |
| [`wp-google-geocoding-plugin`](packages/wp-google-geocoding-plugin) | plugin | Demonstration WordPress plugin showing Google Geocoding API library integration |
| [`wp-inline-sync`](packages/wp-inline-sync) | library | Lightweight WordPress library for inline batch sync operations with progress UI. Register sync operations that run directly on existing admin screens. |
| [`wp-ip-utils`](packages/wp-ip-utils) | library | A lean WordPress utility for IP address validation, CIDR operations, and GDPR-compliant anonymization |
| [`wp-ipinfo`](packages/wp-ipinfo) | library | A PHP library for integrating with the IPInfo.io API in WordPress, providing geolocation, ASN data, privacy detection, and hosting information. Features plan-aware responses and WordPress transient caching. |
| [`wp-ipqualityscore`](packages/wp-ipqualityscore) | library | A PHP library for integrating with the IPQualityScore API in WordPress, providing proxy, VPN & email validation, phone verification, dark web monitoring, URL scanning, and fraud prevention. Features comprehensive response handling and WordPress transient caching. |
| [`wp-logger`](packages/wp-logger) | library | A simple, lean logging library for WordPress plugins and themes with registry pattern support. |
| [`wp-login-activity`](packages/wp-login-activity) | plugin | Lightweight login activity tracking for WordPress with country-based new-location alerts. BerlinDB storage, visitor-country geo, no bloat. |
| [`wp-mapsco-geocoding`](packages/wp-mapsco-geocoding) | library | A PHP library for integrating with the Maps.co Geocoding API in WordPress, providing both forward and reverse geocoding capabilities with WordPress transient caching. |
| [`wp-mapsco-geocoding-plugin`](packages/wp-mapsco-geocoding-plugin) | plugin | Demonstration WordPress plugin showing Maps.co Geocoding API library integration |
| [`wp-maxmind-minfraud`](packages/wp-maxmind-minfraud) | library | A PHP library for integrating with the MaxMind minFraud Score API in WordPress, providing fraud risk scoring (0-99), IP reputation, and email/billing/shipping risk signals. Built around WordPress's HTTP API with transient caching. |
| [`wp-money`](packages/wp-money) | library | Integer-minor-unit money formatting and parsing for WordPress. 136 currencies with the correct decimal exponent, so the twenty that are not two decimal places are right. |
| [`wp-object-utils`](packages/wp-object-utils) | library | Find a post, term or user by whatever you were handed: an id, a slug, a name, an email or the object itself. |
| [`wp-protected-folders`](packages/wp-protected-folders) | library | Upload folders a web server refuses to serve, and a local delivery path that hands off to object storage when there is one. |
| [`wp-proxycheck`](packages/wp-proxycheck) | library | A PHP library for integrating with the ProxyCheck.io API in WordPress, providing proxy & VPN detection, disposable email verification, geolocation, and risk assessment. Features comprehensive response handling and WordPress transient caching. |
| [`wp-referrer-utils`](packages/wp-referrer-utils) | library | A lean WordPress library for HTTP referrer detection and analysis |
| [`wp-register-columns`](packages/wp-register-columns) | library | Lightweight library for registering custom columns in WordPress admin tables. |
| [`wp-register-content-types`](packages/wp-register-content-types) | library | Register WordPress post types and taxonomies with labels that use their own name, generated from a singular and a plural. |
| [`wp-register-cron`](packages/wp-register-cron) | library | Declarative WordPress cron jobs and custom schedules, cleaned up properly on uninstall. |
| [`wp-register-emails`](packages/wp-register-emails) | library | Merge tags, HTML email components and named transactional emails for WordPress plugins. |
| [`wp-register-fields`](packages/wp-register-fields) | library | Register custom fields on posts, terms, users, quick edit and bulk edit. |
| [`wp-register-flyouts`](packages/wp-register-flyouts) | library | Lightweight flyout panels for WordPress admin interfaces |
| [`wp-register-importers`](packages/wp-register-importers) | library | Declarative CSV import screens for WordPress plugins: field mapping, validation, dry runs and batch processing. |
| [`wp-register-notices`](packages/wp-register-notices) | library | Declarative WordPress admin notices — dismissible, per-user, and shown after a redirect. |
| [`wp-register-onboarding`](packages/wp-register-onboarding) | library | Declarative multi-step setup wizards for WordPress plugins, with fields rendered by the field kit. |
| [`wp-register-pages`](packages/wp-register-pages) | library | Create the pages a plugin needs on activation, remember their IDs, and label them in the admin list. |
| [`wp-register-plugin`](packages/wp-register-plugin) | plugin | A universal WordPress plugin registration system with flexible requirements checking and conflict detection. Simplifies plugin development with smart defaults for EDD, WooCommerce, Elementor, and custom ecosystems. |
| [`wp-register-reports`](packages/wp-register-reports) | library | WordPress library for registering report pages with charts, tiles, tables, and CSV export functionality. |
| [`wp-register-setting-fields`](packages/wp-register-setting-fields) | library | Registers a tabbed WordPress settings page from a field configuration, rendered by wp-field-kit. |
| [`wp-register-tables`](packages/wp-register-tables) | library | A declarative WordPress admin table registration system for BerlinDB-powered plugins |
| [`wp-s3-browser`](packages/wp-s3-browser) | library | A comprehensive PHP library for integrating S3-compatible storage providers with WordPress. Features advanced media browser, upload/download management, presigned URLs, and support for multiple providers including AWS S3, Cloudflare R2, DigitalOcean Spaces, and more. |
| [`wp-s3-signer`](packages/wp-s3-signer) | library | AWS Signature Version 4 signing for S3-compatible object storage in WordPress. Presigned URLs, signed request headers, and a thin WP HTTP API transport. No SDK. |
| [`wp-server-utils`](packages/wp-server-utils) | library | A lean WordPress library for server environment detection and basic system information |
| [`wp-signed-tokens`](packages/wp-signed-tokens) | library | HMAC-signed, expiring, namespaced tokens for URLs. Download links, magic sign-in, password resets and unsubscribe links with no database row. |
| [`wp-slurp`](packages/wp-slurp) | library | Include every PHP file in a directory, in a fixed order. |
| [`wp-status-badge`](packages/wp-status-badge) | library | A lightweight WordPress library for rendering styled status badges |
| [`wp-storage-utils`](packages/wp-storage-utils) | library | The three storage operations WordPress lacks: cache-or-compute, delete-by-prefix, and reading a stored value as the type it is meant to be. |
| [`wp-string-utils`](packages/wp-string-utils) | library | Essential string manipulation utilities for WordPress development |
| [`wp-user-agent-utils`](packages/wp-user-agent-utils) | library | A lean WordPress utility for browser detection, device recognition, and bot identification |
| [`wp-visitor-country`](packages/wp-visitor-country) | library | Resolve a visitor's country from CDN and server-level request headers (Cloudflare, AWS CloudFront, Fastly, BunnyCDN, mod_geoip). Zero dependencies, framework-agnostic, signature-gated to defeat trivial spoofing. |
| [`wp-webhooks`](packages/wp-webhooks) | library | Signed webhooks: Stripe-compatible signatures, replay protection and a status-aware retry policy. |
