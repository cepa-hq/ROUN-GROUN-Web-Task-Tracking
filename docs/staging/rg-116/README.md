# RG-116 — staging render-blocking repair

Implemented on `https://testarea.roungroun.com/`. Final installed Performance version: **1.4.3**. The Core Header template was also updated. Both live sources were read back on 8 December 2026 and matched the final snapshots, ignoring terminal newlines. Production was not edited and no plugin was installed.

## Result and coverage

- Current-version crawl: **42 HTTP targets**, including **36 HTML routes**. The HTML parser found **zero external blocking stylesheets and zero synchronous external scripts in their document heads**, excluding no-JavaScript fallbacks. This is an HTML audit, not a claim that every network request or every Lighthouse suggestion disappeared.
- Responses: 38 HTTP 200, two intentional missing-page HTTP 404, private Feedback context HTTP 401, and the buy-token endpoint's expected HTTP 405 for a GET. No HTTP 5xx.
- Final native browser sweep: **54/54 page/viewport measurements passed**, all HTTP 200, no load errors and no horizontal overflow. Includes six products, categories, search, policies, account, wishlist, cart, checkout, contact and request pages at 390px and 1280px.
- An additional 12 representative checks at 320px and 768px passed. Verified route URLs after iframe navigation to avoid recording an earlier page.
- **74 behavioral regression checks plus two PHP syntax checks passed** under PHP 8.2 WASM. Native WordPress's save/loopback validation also passed for the final files.
- Search returned the resistance-band result; cart opened and closed; signed-in Orders loaded its seven status filters; product photo switching and GREEN variation rendered correctly. No order, payment, cancellation, return, contact form or account registration was submitted. Checkout's browser test used the empty-cart screen.

## Sources changed and why

| Live file | Change | Reason |
| --- | --- | --- |
| `wp-content/plugins/roun-groun-performance/roun-groun-performance.php` | `RG_Site_Delivery::blocking_script` and contained local-asset resolver | Remove network waits for known synchronous dependencies without changing their execution order. Uses identical installed bytes at the original tag position. Covers jQuery, migrate, native WP helpers, sign-in, current and legacy Woo blockUI handles, password-strength meter and five native Woo checkout helpers. |
| Same file | `trim`, `style`, shared `context_content` | Remove unused native Woo presentation only on proven custom routes; deliver retained critical CSS in its original cascade/media position. Includes native Woo, Select2, brands, Dashicons, HurryTimer, Contact Form 7 and Shipping styles. Native commerce pages, embeds and unknown layouts retain their presentation. |
| Same file | `RG_Performance::footer_assets` | Add native lazy loading and asynchronous decoding to the existing footer wordmark, preserving an explicit existing loading choice. |
| `wp-content/plugins/roun-groun-core-header/includes/header.php` | Native attachment lookup, `srcset` and CSS-matched `sizes` | Serve existing smaller logo derivatives. Safely resolves verified original/derivative filenames; unknown or external artwork retains its configured fallback. No hardcoded attachment ID. |

The shared configured logo's 300px derivative is 6,696 bytes versus 26,186 bytes for the former 1024px request. Browser checks confirmed the 300px source was selected for the small header. Artwork, dimensions, alternative text and high fetch priority remain intact.

## Delivery safeguards and tradeoff

The fixed script allowlist checks the expected host and path, the actual HTML `src`, extension, readable local file and realpath containment. It preserves script ID/type/nonce. Async, deferred, module, integrity-protected, onload-dependent, missing, external/CDN-rewritten and unknown scripts pass through. Closing-script tokens and a 256 KiB total script budget also trigger the original external fallback. Gateway scripts are outside the allowlist.

Critical CSS retains media, nonce, cascade order and relative URL bases. Imports, closing-style tokens, missing files and the 512 KiB CSS budget use the original fallback. Dependency registrations are retained. Future unknown assets remain native rather than being guessed safe to transform.

Inlining removes blocking round trips while increasing the HTML payload and reducing separate asset-cache reuse for those dependencies. It does not remove their CPU work. Existing gallery-node preservation, native variation handlers, tracking/consent ownership, checkout restrictions, cache isolation, robots protections and policy wording were retained.

## PageSpeed evidence and limits

Before this pass, mobile PSI flagged estimated blocking savings of 540ms on Shop, 2,870ms on Product, 730ms on Privacy and 480ms on Account. The subsequent five-page PSI set no longer flagged render-blocking requests on Home, Shop, Product, Privacy or Account. See the saved report URLs and calculator links; numbers are lab samples, not real-user Core Web Vitals.

Scores varied substantially between runs. For example, Home scored 96 in one after-run and 74 in another; Product LCP was 3.0–4.8 seconds in several runs and 10.8 seconds in a later repeat. Do not present the best run as a guaranteed improvement. The high-CPU Home report attributed 1,685ms of long tasks to Google Tag Manager/Google advertising and analytics scripts. Tracking and consent were preserved. Product image delivery still has an estimated sizing opportunity; native full-resolution zoom and variation galleries were preserved.

Fresh 8 December mobile checks also found no render-blocking warning on Contact, Shipping Policy or Checkout. Shipping scored 89 with FCP/LCP 1.436s; Checkout scored 98 with FCP/LCP 1.410s. Contact first scored 55 with FCP/LCP 5.354s, then repeated at 99 with FCP/LCP 1.410s and no intervening source change. Contact has no heading visibility gate and its font already uses swap; the outlier was not used to justify an unrelated visual change. These later runs used Lighthouse 13.7.0; the earlier five-page set used 13.6.0. See `psi-extra.json` and `contact-repeat.json`.

Existing browser caching was already enabled with a 31,557,600-second setting. A direct font response returned `Cache-Control: public, max-age=2592000`; some Hostinger CDN responses still showed older seven-day TTLs. No server/Hostinger account configuration was changed, and HTML for private checkout/account sessions remains uncached. A guest checkout HTTP crawl took 10.4 seconds in one sample; the final signed-in browser sweep measured checkout TTFB at 613ms/747ms and load at 2.239s/1.366s for phone/desktop. These are different sessions and measurement conditions.

The Site Health check returned 20 good, four recommended and zero critical results. Existing recommendations include plugin/theme updates, PHP version and a late LiteSpeed LQIP scheduled event. These were not silently treated as failures caused by this change. The PHP error-log query returned no Performance plugin matches.

## Checkpoints, tests and rollback

`performance-before.php` is 1.3.2; `header-before.php` is the original template. The `*-after.php` files are the final deployed code. `checksums.json`, `forward.patch` and `rollback.patch` describe only the two changed source files. Plans and subsequent scope additions are recorded before edits in issue #116.

To reproduce local PHP checks: install the pinned dependencies in `package.json`, then run `npm test` in this directory. The runner extracts actual class declarations from the final source and exercises the delivery implementation with controlled WP mocks. The browser and HTTP evidence supplement those tests; mocks alone do not establish live behavior.

For rollback, first compare the live files to the final snapshots to preserve later agents' changes. Restore the two before snapshots through the established native WordPress editor, or apply the reverse patch to matching files. Purge affected staging page caches through LiteSpeed. Do not disable the entire Performance plugin as a routine rollback: it also contains earlier independent SEO, gallery, tracking and cache safeguards. No database rollback is required.

This branch records the staging deployment for review. Do not merge it as an automated website deployment or assume it has been published to production.
