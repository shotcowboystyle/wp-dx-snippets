# Review: wp-dx-snippets (2026-12-05)

Static review of all 63 packages plus monorepo setup. Tick items off as you go.

Legend: **Fixed** = done in this pass. Unmarked = open, your call.

## A. Internal `shotcowboystyle/*` dependencies

Nothing is published (personal toolkit, consumed by Composer path repository;
see README "Using a package in a project"). `pnpm deps:report` prints the
internal-dependency map if you need it.

### Dependency hygiene

- [x] **Fixed** — plugins required packages that don't exist: `ipinfo`, `ipqualityscore`, `proxycheck`, `google-address-validation`, `google-geocoding`, `mapsco-geocoding` → now the `wp-*` names.
- [x] **Fixed** — wp-login-activity required `visitor-country` → `wp-visitor-country`.
- [x] **Fixed** — wp-conditions required `shotcowboystyle/email-blocklist` (not in repo, never imported) → dropped.
- [x] **Fixed** — wp-edd-registrars composer name was `shotcowboystyle/edd-registrars` → `wp-edd-registrars` (matches dir).
- [x] **Fixed** — PHP floor: plugins said `>=7.4`, wp-login-activity `>=8.0`, but every library needs `>=8.3` → `>=8.3` + `Requires PHP: 8.3` headers.
- [x] **Fixed** — per-package `repositories: vcs` blocks replaced by one path repo (`../*`, every sibling pinned `dev-main`) so local installs link siblings on any branch.
- [x] **Fixed** — register-custom-columns-plugin (example plugin) required `shotcowboystyle/register-custom-columns` and called `ColumnHelper`, `register_edd_columns()` and `inline_edit`, none of which exist. Rewritten against wp-register-columns (posts, comments, terms, media, users, plus a list filter, bulk action and ajax row action) and wp-edd-registrars (EDD discounts/customers/orders). Moved to `examples/register-custom-columns-plugin` (not a package; out of `pnpm deps:report`), still covered by PHPStan (0 baseline entries), phpmd and phpcs. Dropped: the EDD discount "savings" column and inline editing (the library has no inline edit).
- [x] **Won't do** — internal constraints stay `dev-main`: packages are consumed from a local clone by path repository, not tagged or published. Consumers set `minimum-stability: dev` + `prefer-stable` (README).
- [x] wp-login-activity hard-codes `"version": "2.0.0"` in composer.json — path repos read the branch; drop the field.
- [x] **Fixed** — declared but never imported: wp-conditions → wp-string-utils; wp-edd-registrars → wp-array-utils; wp-ipinfo and wp-ipqualityscore → wp-countries. Dropped from `require` (wp-ipinfo/wp-ipqualityscore ship their own country tables, see D3; add wp-countries back when D3 is done). This also moves wp-countries out of Wave 2 and wp-string-utils/wp-array-utils out of those packages' deps — rerun `pnpm deps:report`.
- [x] **Fixed** — wp-register-importers `Row/Check.php` checked `class_exists('Shotcowboystyle\Currencies\Currency')` — no such class, so `supported()` returned true and **currency validation accepted anything**. Now `Shotcowboystyle\Money\Currencies::supports()`; wp-money moved from `suggest` to `require`. Test: `RowTest::test_currency_column_rejects_unknown_codes`.

## B. Runtime breakage (half-finished vendor-namespace rename)

All fixed, guarded by `pnpm check:namespaces` (CI + pre-commit), which reports 81 bad files on the original commit and 0 now.

- [x] **Fixed** — wp-conditions: 47 files declared `namespace <old vendor>\Conditions\…` under a `Shotcowboystyle\` PSR-4 map → `Conditions::get_all()` fatal "class not found". Plus 144 `use <old vendor>\…` and the FQCN at `Conditions/Core/Payment.php:196`.
- [x] **Fixed** — wp-s3-browser: 21 traits under `<old vendor>\S3\…`, 83 imports, `new \<old vendor>\S3\Models\S3Bucket` in `Traits/Client/Buckets.php`, `<old vendor>\S3Signer` imports.
- [x] **Fixed** — wp-proxycheck: `src/Response/{Client,Dashboard}/*` namespaces (Client.php instantiates them).
- [x] **Fixed** — wp-login-activity: `Database/*/Activity.php` namespaces, BerlinDB `::class` strings, util imports.
- [x] **Fixed** — wp-register-flyouts JS: 5 scripts read a `window.<OldVendor>Flyouts` global (PHP publishes `ShotcowboystyleFlyouts`) → TypeError on load; `core/manager.js` checked an `<OldVendor>FieldKitModules` global so fields inside flyouts never initialised. Regression test: `tests/js/globals.js`.
- [x] **Fixed** — 5 plugins committed a `vendor/` whose autoloader pointed at directories that don't exist and held stale copies of the old vendor's packages; mapsco + register-custom-columns plugins required a `vendor/autoload.php` that wasn't there. `vendor/` is now untracked; build it at release time.
- [x] **Fixed** — ~2,400 old-vendor text domains in wp-conditions and 87 in wp-s3-browser → `'shotcowboystyle'` (phpcs `TextDomainMismatch` failed both packages' lint). Any existing .po/.mo files for these strings stop applying.
- [x] **Fixed** — public API prefixes: hooks, UA string (`Shotcowboystyle-S3-Client/1.0`) and docblocks in wp-s3-browser are all `shotcowboystyle` now; no mixed prefixes remain.

### Found by PHPStan (all fixed, each with a fail-before/pass-after test)

- [x] **Fixed** — wp-ipinfo `src/Response.php` called `Locations::…` without importing `Utils\Locations` → every country helper (`get_country_name`, flag, currency, continent, `is_eu`) fatal "Class not found". Test: `tests/ResponseTest.php`.
- [x] **Fixed** — wp-proxycheck `Traits/Dashboard.php` read `$this->enable_cache` / `$this->cache_expiration`, which don't exist (settings live in `cache_settings`) → warnings on every dashboard call and the cache never worked. Now `is_cache_enabled()` / `get_cache_expiration()`. Tests in `tests/ClientTest.php`.
- [x] **Fixed** — wp-login-activity `Admin/ListTable::get_hidden_columns()` called `parent::get_hidden_columns()`; `WP_List_Table` has no such method → fatal on the full activity screen. Now core's global `get_hidden_columns( $this->screen )`. Test in `tests/run.php`.
- [x] **Fixed** — wp-login-activity Row/Logger called a wp-user-agent-utils API that no longer exists → now `UserAgent::browser/os/device_type/describe/current`. Tests in `tests/run.php`.
- [x] **Fixed** — wp-login-activity `src/functions.php` (Composer `autoload.files`) did `defined('ABSPATH') || exit;` → any CLI process loading the autoloader (PHPStan, phpunit, wp-cli bootstraps) exited silently. Now `return`.
- [x] **Fixed** — wp-register-importers declared global `get_importers()`, which WordPress core already defines (`wp-admin/includes/import.php`) → "Cannot redeclare" fatal in admin. Renamed `get_importer()`. Test: `tests/FunctionsTest.php`.
- [x] **Fixed** — wp-register-flyouts `Components/PaymentMethod::load_svg()` passed a stale 3rd arg to `shotcowboystyle_get_composer_file()` (the `$sanitize_svg` flag removed in wp-composer-assets 2.2.0).
- [x] **Fixed** — wp-string-utils / wp-format-utils tests asserted initials of the old vendor names.
- [x] **Fixed** — wp-s3-browser `Traits/Client/*` `$cache_key` possibly undefined (initialised); wp-register-columns `Filters/Post.php` registered `parse_query` (an action) with `add_filter`; ipqualityscore-plugin URL-scan results were never rendered (`render_url_results()` had no `case 'url'`) and 5 unreachable `break`s after `exit`; unused `wp-edd-registrars` `Traits/Request` and `EmailTags::$file` removed; `Email::parse()` / `Breadcrumbs::create()` unsafe `new static`; EDD table `get_meta()` objects-or-ids; several wrong docblock types.
- [ ] Remaining findings are in `.config/phpstan-baseline.neon` (mostly EDD/WooCommerce/AffiliateWP symbols with no stubs, wp-s3-browser `Interfaces\Response` missing methods, `isset`/nullsafe noise on WP/WC core objects). `pnpm analyse` gates new code only.

- [x] **Fixed** — wp-money `phpcs.xml.dist` description said it "signs S3 requests" (copy-paste from wp-s3-signer).

## C. Dead code

`pnpm deadcode` (shipmonk dead-code-detector, report only): **1,214 findings** — 1,080 methods, 78 constants, 53 never-read properties, 3 enum cases. Most are public library API with no caller _inside this repo_ (expected for libraries); top packages wp-ipqualityscore 124, wp-s3-browser 114, wp-conditions 74, wp-s3-signer 57, wp-proxycheck 54. phpmd `unusedcode`: all 17 unused locals fixed; its 16 "unused private methods" and 3 "unused private fields" were checked and are false positives (callable-array refs like `[ $this, 'x' ]`, trait-shared members, `$plan->replace()` on an instance), not dead code. Unused-parameter hits are hook/interface signatures. JS: `pnpm fallow` is clean (its 60 "unused file" hits were all PHP-enqueued assets; now declared as entries).

- [ ] Called only from tests: wp-register-reports `ComponentRenderer::format_change()`, `ScreenOptions::is_component_visible()`, `TabManager::render_tabs()` / `has_tabs()` (PageRenderer uses a local `$has_tabs`); wp-proxycheck `Response/Dashboard/Base::get_array()`; wp-edd-registrars `Abstracts/Columns::check_column_permission()`.
- [ ] Never referenced: wp-s3-browser `src/Cli/Commands.php` (no `WP_CLI::add_command` anywhere — register it or delete); wp-register-emails `Parts/Logo.php`; wp-field-kit `Context/CommentMetaContext.php` (probably intended API).
- [ ] Commented-out AffiliateWP block: wp-conditions `src/Conditions.php:105-108`.
- [ ] Dead fallback: wp-register-emails `Components/SubscriptionStatus.php:93-97` guards `function_exists('format_money')` and falls back to `'$' . number_format($amount/100, 2)` — wp-money is a hard dependency, and the fallback is wrong for non-USD.
- [ ] Unused `use` imports: wp-inline-sync `Sync.php:21`; wp-s3-browser `Traits/Api/Bucket.php:23`, `Traits/Client/{Buckets.php:22,File.php:23,Files.php:22}`, `Models/S3Object.php:19`, `Rest/Controller.php:35`; wp-register-tables `Traits/{BulkActions,ActionProcessing}.php:15`; wp-visitor-country `Country.php:15`; wp-register-flyouts `Flyout.php:20`, `Components.php:16`, `Components/LineItems.php:18`; wp-edd-registrars `EmailTagFunctions.php:14`; wp-conditions `Integrations/WooCommerce/Customer.php:21`, `Integrations/EDD/{Cart,Product}.php:18`, `REST/Users.php:22`.

## D. Duplicated code

Ranked by payoff. Measured with `pnpm dupes` (jscpd, ≥12 lines/80 tokens, tests excluded): **PHP 5.8% duplicated (10,460 of 180k lines, 591 clones)**, JS 1.45%, CSS 0.95%. 2,463 duplicated lines cross package boundaries; the rest is within a package. Biggest in-package: wp-field-kit 1,650 lines, wp-conditions 1,570, wp-s3-browser 724, wp-edd-registrars 655, wp-register-emails 611, wp-register-columns 490. Biggest cross-package: the geo/IP API clients (google-address-validation ↔ google-geocoding 263, ↔ ipinfo 193, ↔ proxycheck 161) — see D1. Full report: `coverage/jscpd/jscpd-report.json`.

- [ ] **D1. API-client boilerplate (~1.2k lines, 8 packages).** `Traits/FailureCache.php` copied 6× (wp-ipinfo, wp-ipqualityscore, wp-proxycheck, wp-google-geocoding, wp-google-address-validation, wp-mapsco-geocoding) — differs only in namespace/error code; `Traits/Cache.php` near-identical in wp-abuseipdb + wp-maxmind-minfraud; `Traits/Parameters.php` API-key/cache getters 5×; `make_request`/`handle_response` (wp_remote_get → is_wp_error → status → json_decode → error key) 6×. → one small shared HTTP-client package.
- [ ] **D2.** `src/Utils/Runtime.php` copied 9× (wp-field-kit, wp-register-{reports,flyouts,importers,emails,columns,onboarding}, wp-inline-sync, wp-protected-folders); only the `LIBRARY` constant differs. → one class taking a library id.
- [ ] **D3.** wp-ipinfo `Utils/Locations.php` (3,437 lines, largest PHP file) re-implements wp-countries (names/flags/continents/EU) + wp-money (currencies); `Utils/IP.php:94-197` re-implements wp-ip-utils.
- [ ] **D4. Security —** wp-field-kit `Context/EncryptedContext.php:271-410` has its own AES-256-GCM + key derivation using different salts from wp-encryption-utils `Traits/Core.php`. Two crypto implementations drift; use wp-encryption-utils.
- [ ] **D5. Security —** proxycheck-plugin `proxycheck-plugin.php:928` (`CF_CONNECTING_IP ?? REMOTE_ADDR`, no trusted-proxy check) and ipqualityscore-plugin `:778` read the client IP straight from `$_SERVER` — spoofable. Use wp-ip-utils `IP::get()` like everything else.
- [ ] D6. Asset URL/version logic: wp-field-kit `Assets.php:267-290` duplicates wp-composer-assets; plugins use `plugins_url()` directly; wp-login-activity `Admin/ActivityPage.php:377-664` is 288 lines of inline CSS/JS.
- [ ] D7. User-agent detection in wp-conditions `Helpers/Request.php:254-328` belongs in wp-user-agent-utils (already a dependency). Haversine distance 3× (wp-conditions `Helpers/Geo.php`, wp-mapsco-geocoding `Response.php`, wp-google-geocoding `Distance.php` — the only one with km+mi).
- [ ] D8. Money: wp-register-flyouts `PriceSummary.php:218` and `LineItems.php:402` have identical private `money()`; `RefundForm.php:133` converts units by hand.
- [ ] D9. Admin menu builder (`parent_slug ? add_submenu_page : add_menu_page`) 6× across register-*; the 6 plugin settings/test pages (5.1k lines) hand-build what wp-register-setting-fields does.
- [ ] D10. In-package: wp-register-fields Post/User/TermFields share ~11 copied blocks (no base class), QuickEdit ≈ BulkEdit; wp-login-activity alert `build_subject/build_body` 5×; wp-edd-registrars `register_dynamic_column_filters` 4×; wp-conditions `Clients/{IPQualityScore,ProxyCheck}.php` share `get_ip`/`get_email_address`.
- [ ] D11. JS/CSS: `escapeHtml` defined 5× (twice in wp-s3-browser); wp-s3-browser `browser.css:366-556` ≈ `upload.css:2-207` (199 lines); google-geocoding vs google-address-validation plugin `admin.js` (3 clone groups, ~80 lines); wp-register-flyouts components share a 33-line block (`action-buttons.js:161` / `refund-form.js:236`); wp-conditions `conditions.js` 528↔569, 741↔805.

## E. Complexity hotspots

PHP thresholds live in `.config/phpmd.xml` (`pnpm complexity`, 281 findings: 37 methods over cyclomatic 15, 50 over NPath 500, 35 over 120 lines, 14 classes over complexity 100); JS in fallow (`pnpm fallow:report`, health 90/A, 150 functions over threshold). Worst PHP by cyclomatic: `ipinfo-plugin.php` `render_single_result` 47 (NPath 1.5×10¹¹), `ipqualityscore-plugin.php` `render_email_results` 40, wp-register-reports `ComponentData::get_all_components_data` 36, `proxycheck-plugin.php` `render_ip_result` 34, wp-s3-browser `Folder::delete_folder` 31, wp-register-tables `AdminNotices::render_admin_notices` 30. Most complex classes: ipqualityscore-plugin `Plugin` 226, wp-conditions `WooCommerce/Order` 195, wp-ipqualityscore `Client` 189.

- [ ] Plugin render methods: `ipinfo-plugin.php:292-529` `render_single_result` (238 lines, ~41 branches); `proxycheck-plugin.php:601-836` `render_ip_result` and `:358-546` `render_test_interface`; `ipqualityscore-plugin.php:1416-1600` `render_email_results` (depth 4); `google-address-validation-plugin.php:288-481`.
- [ ] wp-s3-browser: `Traits/Client/Folder.php:178-416` `delete_folder` (239 lines, 29 branches, depth 5 — and untested, see F); `Rest/Controller.php:169-410` `register_rest_routes` (242 lines); `Traits/Client/File.php` `put_object` (160) / `object_exists` (145, depth 4); `Traits/Client/Buckets.php:129-263` (depth 5).
- [ ] wp-register-reports `Rest/ComponentData.php:82-267` (186 lines, depth 5); wp-register-tables `Traits/BulkProcessing.php:46-195`, `Traits/AdminNotices.php:42-175`; wp-inline-sync `RestApi.php:283-424`; wp-register-emails `Components/{ShippingTracker,RewardBalance,EventDetails}::render()` (~135 lines, depth 5).
- [ ] wp-conditions `Conditions/*/get_all()` are 500–850-line definition arrays (WooCommerce/Order.php 853 lines) — low branching, but split per group for reviewability.
- [ ] JS: wp-conditions `conditions.js:30` `getOperators` (cyclomatic 37); wp-register-reports `reports.js:664` (cyclomatic 36, cognitive 40); wp-field-kit `field-kit.js` is 4,408 lines (`applyState` :3673, `build` :925); `reports.js` 1,853 lines.

## F. Testing

- [x] **Fixed / added** — wp-ipqualityscore `tests/TransactionTest.php`: card + user-context allowlists (full PAN / raw password never reach the API), custom variables can't overwrite fields.
- [x] **Fixed / added** — wp-s3-browser `tests/Utils/ValidateFolderNameTest.php`. **Bug fixed:** `Validate::folder_name()` used `\s` and `$`, so tabs, embedded newlines and a trailing newline passed into S3 keys; now plain spaces and `\z`.
- [x] **Fixed / added** — wp-login-activity CSV formula-injection guard (`Exporter::csv_safe`) in `tests/run.php`; that harness was never run by anything — now `composer test` / turbo.
- [x] **Fixed / added** — wp-register-flyouts `tests/js/globals.js` (see B).
- [x] **Fixed** — source-text assertions written for WPCS-formatted JS (`function ( item )`, single quotes, tab indents) went red once the JS was reformatted Prettier-style: wp-field-kit `tests/js/smoke.js` (9 checks), `LicenseStateTest`, `OembedTest`, `PasswordRevealTest`, wp-register-reports `ChromeTest`. Now quote/whitespace/indent-agnostic regexes. Longer term, prefer behaviour tests against the vm DOM.
- [x] **Fixed / added** — wp-ipinfo `tests/ResponseTest.php`, wp-proxycheck dashboard cache tests, wp-login-activity ListTable/UA tests, wp-register-importers `tests/FunctionsTest.php` (see B).
- [ ] **Shared test stubs.** 55 hand-rolled `tests/bootstrap.php` (7.4k lines) redeclare the same WordPress stubs (`WP_Error` 17×, `__` 16×, transients 11×, `wp_remote_*` 6–8×). wp-field-kit `tests/stubs.php` is already reused by 5 packages via vendor, but it's export-ignored so `--prefer-dist` installs lose it. → private `packages/wp-test-stubs` (require-dev, path repo).
- [ ] phpunit configs: 8 `phpunit.xml` vs 47 `.xml.dist`; `failOnRisky` only in 11, `failOnDeprecation` in none. Normalise.
- [ ] Untested logic, highest value first:
  - [ ] wp-login-activity `Notifications/FailedLoginBurstAlert` (threshold/window), `Notifications/Recipients`
  - [ ] wp-s3-browser `Traits/Client/Folder::delete_folder` (recursive delete + `proceed` filter), `PresignedUrls::get_presigned_upload_url(_or_fallback)`, `Xml/Extract` + `Responses/*` mappers, `Validate::cors_rules`
  - [ ] wp-encryption-utils `Traits/Core::change_key` (rotate then decrypt old data), `Traits/AutoIntercept` (transparent option encryption) — no method tested
  - [ ] wp-register-importers `Csv/Upload::receive` (extension + finfo MIME + `move_uploaded_file`; needs a seam), `Row/Check::is_missing`
  - [ ] wp-proxycheck `Traits/Parameters` `is_country_blocked/allowed` (block decisions; `set_blocked_countries` silently enables ASN lookup), rest of `Traits/Dashboard` (caching now covered)
  - [ ] wp-conditions `Conditions/Core/Payment`, `Clients/{ProxyCheck,IPQualityScore,IPInfo}`, `Integrations/{EDD,WooCommerce}/Customer` (lifetime spend)
  - [ ] wp-visitor-country `Sources/HeaderSource` — direct tests for missing CDN signature and sentinel values
  - [ ] wp-email-utils `Sanitize::sanitize_pattern`, `Transformation::to_masked/with_subaddress/without_subaddress`, `Comparison::same_domain`, `Data/Typos`
  - [ ] wp-webhooks `Verification` (covered only indirectly)
  - [ ] wp-edd-registrars `Downloads/{Variable,Single}PriceOptions`, `CallbackProcessor`, `TagBuilder`
  - [ ] wp-register-emails `Components/*` — one render-and-escape test across components
  - [ ] wp-ipinfo `Info/*` mappers, `Traits/FailureCache`
  - [ ] the 7 `*-plugin` packages have no tests — at least settings sanitisation
- [ ] JS without tests (only wp-field-kit smoke + wp-register-reports have any): money math in wp-register-flyouts `line-items.js` / `refund-form.js` first, then wp-s3-browser `browser/upload.js` / `core.js`, wp-conditions `conditions.js`, wp-inline-sync, wp-register-tables `inline-edit.js`, wp-register-importers. Same node + `vm` approach as the existing two.
- [x] Full `pnpm test`, `test:js`, `lint`, `format:check` now green in all 63 packages (229 turbo tasks). The old per-package CI hid this: dispatch-only, 11 workflows lacked `pipefail` (failures exited 0), 6 gated lint on PHP 8.2, which wasn't in the matrix.
