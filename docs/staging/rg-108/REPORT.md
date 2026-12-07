# RG-108 — staging cache boundaries and Buy now

Owner-authorized staging implementation, 7 December 2026 (India). Issue #108 records the plan before source edits. Production was not changed. No new plugin was installed, and no customer order, payment, email, refund, survey response or product price/stock was created or altered.

## Root causes and final behavior

1. Catalogue REST responses previously returned no-store while still reporting LiteSpeed HIT. REST caching was enabled for 604800 seconds. An HTTP header alone did not establish the server cache boundary.
2. Product Studio embedded a Buy now nonce in public product HTML with a seven-day cache lifetime. That lifetime exceeds WordPress nonce validity. There was no refresh path.

Existing Product Studio now requests a fresh nonce using an uncached POST immediately before Buy now submits its native form. Token issuance never writes the cart. WooCommerce remains the sole cart writer and validates quantity, variation, price, availability and extensions. Pending double clicks are blocked. Network failure unlocks a clear retry without adding anything. Stale/no-JavaScript forms return a private, newly generated form with a retry message and no purchase intent.

Existing Performance plugin now owns a shared cache policy for rgh, rgfs and wc/store REST namespaces, plus account, cart, checkout, feedback and request pages. It emits explicit LiteSpeed no-cache control as well as private/no-store HTTP headers. The HTTP boundary applies only to incoming REST_REQUEST requests: Home Studio's internal rest_do_request calls must not disable caching of the surrounding public homepage. A live regression caught this interaction and it was fixed before completion.

Custom product placements are tagged with product and parent IDs when price or stock status is read. Normal WooCommerce product/variation saves and stock updates queue invalidation of affected product tags, homepage and shop; the batch flushes before LiteSpeed sends purge headers. Deletions capture parent IDs before removal. This uses the installed LiteSpeed public API hooks, verified in its source. Public presentation caching and Memcached object caching stay enabled.

## Changed code

| Existing file | Changed parts |
|---|---|
| wp-content/plugins/roun-groun-product-studio/includes/buy-now.php | boot hooks; stale-token prepare guard; private response; fresh_token AJAX handler; product-only submit interception |
| wp-content/plugins/roun-groun-performance/roun-groun-performance.php | appended RG_Commerce_Cache class and boot; existing performance behavior preserved |

`buy.patch` and `perf.patch` are the FINAL patches from the captured pre-change files. Earlier perf.patch content in checkpoint history is superseded. Deployed files were independently read back and matched the tested final source exactly.

SHA256:

| File | Before | Final |
|---|---|---|
| buy-now.php | 27b2de0b76b8028809d7ac1ec6cd4659c65e39b550434a2241a379771b0d703e | 7f81fceda394a7e3270c2e3da1105a8929b4f306d986aeb16a412afe1dbfe93b |
| performance.php | 86b5c7cd356b84397dee4362933f3d7a6c835123d92b372bf774fe25ffb0ac79 | 401525ae7a1b65c6a7c8187616017a89d25509ad83eaa6bc56f1ce032ae7a8af |

## Saved LiteSpeed settings

| Setting | Before | Final |
|---|---|---|
| Enable Cache | ON | ON |
| Cache REST API | ON | OFF |
| Public TTL | 604800 | 3600 |
| Front Page TTL | 604800 | 3600 |
| Private TTL | 1800 | 1800 |
| Do Not Cache URIs | empty | prefixes below |
| Do Not Cache Query Strings | empty | rest_route |
| Object Cache | ON, Memcached | preserved |
| ESI | OFF | preserved |

Excluded URI prefixes:

```
^/wp-json/rgh/
^/wp-json/rgfs/
^/wp-json/wc/store/
^/feedback/
^/my-account/
^/cart/
^/checkout/
```

Saved through native admin and read back. Cleared the old LiteSpeed page cache using its purge implementation; object cache, sessions and rate limits were not flushed. No uncovered CDN layer was reported by the purge tool. Live Hostinger CDN results distinguish public HIT from private DYNAMIC/BYPASS.

## Verification

- PHP 8.2.35 syntax validation and 25 meaningful source-level regressions passed, including internal/external REST boundary, published/draft/protected product token checks, stale-token rejection, native cart delegation, namespace matching, variation/parent tags, deduplication and purge timing.
- JavaScript submit harness passed: fresh token replaces stale input; exactly one native submit; quantity and variation preserved; pending double-click protection; offline retry; browser validation; ordinary Add to cart unaffected.
- 13 targeted live checks passed: repeated token POSTs uncached; no cart write from token issuance; GET 405; invalid product 404; forced expired token with add-to-cart cannot add; private retry; fresh native Buy now reaches checkout with quantity two; catalogue pretty and rest_route query variants uncached; Woo Store cart API uncached.
- Browser test as signed-in staging user: selected Pink/Red bands; Buy now reached native checkout with exactly one matching variation. Removed that temporary item; cart visibly empty afterward.
- Final public cache verification: homepage MISS then HIT; shop HIT; repeated canonical catalogue requests no LiteSpeed HIT and Hostinger DYNAMIC, private/no-store. See cache-boundary-results.json.
- Broad cache/session regression results are saved separately as final-regression-results.json, including two independent guest carts, rejection of another guest's nonce, prices, header counts, account/returns/survey privacy and cleanup.

No visual template or CSS was changed. This is a cache and purchase-form verification, not a certification of all business workflows. No payment was attempted. Actual return commit/refund/email end-to-end testing remains outside this fix; RG-106's prior request-QA fixture limitation is not silently resolved by these changes. Product-change invalidation was source-tested against mocked Woo hooks and installed LiteSpeed API; real stock and prices were deliberately not mutated to test it.

## Promotion and future maintenance

Promote BOTH existing plugin changes AND the saved LiteSpeed settings together; copying page content or plugin files alone does not establish production cache configuration. Review current production source before applying patches so concurrent work is preserved. Purge production page/CDN caches once after the owner approves and performs publication; then repeat public HIT/private no-store, expired-token recovery, variation/quantity and independent-session tests on production without placing orders.

Future custom commerce APIs should be registered within these guarded namespaces, or explicitly added to the policy. New product renderers must use Woo product getters so tags attach. Imports must use WordPress/WooCommerce save/stock APIs; direct SQL writes bypass normal invalidation hooks. Keep force-cache rules empty for guarded routes. Do not disable nonce validation or AJAX-add an item before native Buy now: that reintroduces earlier duplicate quantity defects.

Rollback: after comparing hashes/current concurrent edits, reverse only these two patches, restore the settings above if required, and purge page cache. Prefer keeping safe exclusions while investigating a regression. Do not deactivate the whole Performance plugin: it also owns prior homepage optimizations. Do not flush object cache as a routine rollback.
