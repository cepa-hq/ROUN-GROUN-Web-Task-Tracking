# RG-106 · Staging cache compatibility audit

6 December 2026. Agent codex-cache-verification. Owner requested verification before publishing after enabling Hostinger LiteSpeed and object caching.

**Release recommendation: HOLD pending two cache configuration corrections and retest.**

## Scope and method

Audited the existing staging WordPress configuration, source integrations, live anonymous HTTP responses, two isolated disposable guest sessions, native product Buy now and checkout entry, and authenticated account/returns/survey pages in the existing browser session. Existing performance work RG102 and RG104 was preserved. This repository is the coordination record.

Site Health reports zero critical issues, active persistent object cache, active page cache and a 5 ms median internal cache response. Public homepage and shop returned LiteSpeed cache hits. Settings showed public/frontpage/REST TTL 604800 seconds, private TTL 1800 seconds, REST caching enabled, logged-in private caching enabled and ESI disabled. No force-cache paths or custom exclusions were configured. Auto purge includes Front page, Home page, Pages, post type and taxonomy archives.

## Findings to address before publication

### 1. Catalogue API is cached despite its live-data contract

Two requests to each of these routes returned HTTP 200, `Cache-Control: no-store` AND `X-LiteSpeed-Cache: hit`.

- `/wp-json/rgh/v1/catalogue?category=20&sort=newest&page=1`
- `/wp-json/rgh/v1/catalogue?category=18&sort=newest&page=1`

The current responses contained the correct distinct three-product sets. The defect is cache retention contrary to the endpoint's explicit no-store header. Its configured REST TTL is seven days. Cached catalogue results can therefore outlive changes unless reliably purged. The Home Studio endpoint returns WP_REST_Response with no-store and lacks a LiteSpeed-specific no-cache signal. Custom catalogue invalidation across REST query variants was not demonstrated.

Recommended correction: disable LiteSpeed REST caching, or explicitly exclude the dynamic Roun Groun/Woo routes with tested purge integration. Disabling REST caching is the simpler narrow configuration choice for this release. Public HTML caching can remain enabled.

### 2. Product HTML lifetime exceeds Buy now token lifetime

Public TTL is seven days. ESI is OFF. Product Studio `includes/buy-now.php` prints `rgps_buy_nonce` into the product form and validates it in `RGPS_Buy_Now::prepare()`. No refresh mechanism was found in that plugin. WordPress's standard nonce validity is 12–24 hours. A product page can therefore retain a Buy now token after expiry.

A clean visitor's normal Buy now test worked immediately, reached checkout and added exactly one item. This does not exercise a product cached beyond token expiry. The delayed failure is established as a source/configuration mismatch, not an observed expired customer purchase during the audit.

Recommended immediate correction: reduce Default Public Cache TTL and Default Front Page TTL to 3600 seconds and purge existing HTML cache. Keep private TTL 1800. A later code enhancement could refresh the Buy now nonce immediately before submitting while retaining native validation.

## Passing live checks

All 44 checks in the isolated-session HTTP suite passed.

| Area | Observed result |
| --- | --- |
| Public caching | Homepage and shop are cache hits |
| Cart, checkout, account and orders | Private/no-store responses, no shared LiteSpeed hit |
| Return list and refund destination account route | Private/no-store responses |
| Survey entry as guest | Redirects to website account login and retains private response |
| Survey context/dashboard APIs as guest | HTTP 401/403, private/no-store |
| Fresh login token | Live no-store endpoint |
| Custom cart/header state APIs | Private/no-store and correct requesting-session content |
| Guest A / Guest B carts | A held quantity 1 while B held quantity 2 |
| Cross-session security | Another guest's cart nonce was rejected with HTTP 403 |
| Totals | Both carts matched current live product price × quantity |
| Header state | Count 1 for A, count 2 for B, both identified as guests |
| Checkout with items | HTTP 200 and private/no-store |
| Cleanup | Both guest carts restored empty |
| Native Buy now | Redirected to checkout, exactly one item, private response, third disposable cart restored empty |
| Catalogue filters | Camping IDs 1044/1063/1197, gym IDs 1099/77/938; distinct results |
| Browser product variation | Pink/Red and Beige/Black were available; selected variation enabled Buy now |
| Browser signed-in account | Correct account view appeared |
| Browser return requests | Requests, quantities and masked refund destination rendered |
| Browser survey | Correct staff-mode form loaded without submission |

Existing Interface checks displayed 41 PASS and zero FAIL. Request Centre fixtures included a failure for `Actual return SQL commit + selected mapping` reported as `No eligible owned completed sample or return commit failed`. The fixture result does not distinguish missing eligible sample from a real commit error. A fresh end-to-end return submission is therefore unverified. No real order/request/refund or feedback response was submitted, and no payment/email was triggered.

## Source review and limitations

- Account, return and feedback controllers contain no-cache protections and ownership checks.
- Cart actions fetch fresh session-bound nonces, validate stock and variations, and reject stale cart hashes.
- Guest homepage catalogue requests omit the public page's REST nonce. Logged-in pages use the shorter private TTL. Wishlist and login handlers fetch fresh tokens from uncached AJAX.
- LiteSpeed's WooCommerce adapter registers product/variation stock purge hooks. Existing auto-purge options cover homepage and pages after content publication/update. A real stock or price edit and its complete invalidation path were not exercised.
- Full successful sign-in/sign-out in a separate customer account, payment authorization, email delivery and a real return/refund/survey submission were not exercised.
- The audit establishes observed behavior and remaining risks. It cannot certify every plugin feature or future token expiry from immediate checks.
- Production must retain its own URLs, indexing controls, Google account connections and live customer/order data during publication. This audit applies to staging.

## Changes

Only disposable guest-cart session state was changed and restored. No code, cache settings, plugin versions, product prices/stock, orders, refund details or live production configuration were modified. Proposed settings corrections require an approved follow-up and retest.

## Verification artifacts

`checks.json` contains 44 sanitized checks and public response metadata. It excludes cookies, nonces, private identifiers and customer data. The native Buy now/filter results and authenticated browser observations are summarized above.

The task branch is `agent/codex-cache-verification/rg-106`. Keep the issue open for corrections/review.
