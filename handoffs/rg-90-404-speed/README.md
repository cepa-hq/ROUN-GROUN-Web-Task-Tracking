# RG-90 — lighter 404 processing

1 December 2026 (India). Implemented on staging only: https://testarea.roungroun.com/404/
Issue: https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/90
Branch: `agent/codex-404-speed/rg-90`, from coordination main `ff256000f810d06e2db68bfae0105044153c7606`.

## Changes and reason

| Existing file | Bounded change | Purpose |
| --- | --- | --- |
| `roun-groun-core-header/templates/site-shell.php` | Two CSS replacements inside the404branch: remove drop-shadow filter from the parent of moving artwork; limit float to two6-second cycles. | Avoid continuously filtering/repainting the whole illustration while retaining its design and initial subtle motion. |
| `roun-groun-performance/roun-groun-performance.php` | Existing presentation trim now omits three Woo global CSS roots and HurryTimer CSS/threeJS roots on404only. HurryTimer preserved if explicit footer/widget context contains it. Filter `rgperf_trim_404_presentations` opts out. Add404-only `rg90=1` cache key to modified cart script. | Remove unrelated countdown and product-page presentation from the recovery page; leave registrations and dependency resolution intact. |
| `rg-customer-studio/assets/cart.js` |404-only shared lazy thenable for existing `ready` state. First `await ready` performs one private read, subsequent/concurrent users share it; failure permits retry; already hydrated state avoids a duplicate read. | Avoid fetching a full cart/product/recommendation payload at recovery-page startup. Existing cart open/mutation paths still await readiness. Non404eager startup and all handlers remain byte-preserved. |

No plugin installed or activated. No theme/vendor/core changes, endpoint, global search change, authorization/nonce rule change or database/options mutation. Header's independent account/cart state, Woo cart fragments, tracking, catalogue and custom cart/auth styles remain. Footer design/content and its existing behavior were not edited. Production untouched.

## Objective before/after result

- Seven unused external files removed from404: `woocommerce-layout-css`, `woocommerce-smallscreen-css`, `woocommerce-general-css`, `hurrytimer-css`, `hurryt-cookie-js`, `hurryt-countdown-js`, `hurrytimer-js`.
- **162775 bytes (~159 KiB) decoded resources removed**, or **26213 bytes (~25.6 KiB) transferred compressed** in these seven successful HTTP200 asset downloads. Counts use39 uniquely identified external assets before and32 after. This is a resource reduction, not a159KB compressed-download claim.
- Full Customer Studio cart fetch no longer starts merely because a404loaded; it starts when an existing cart-ready path is used. Private data remains private and uncached.
- Parent artwork filter is now `none`; motion has two cycles rather than infinite. Reduced-motion override remains in place.

## Verification

- Local `node --check` passed. PHP8.2.35 parsed both modified PHPfiles. Ten local checks passed, including scoped lazy startup, concurrency/reuse/retry, existing hydrated state, normal eager path, PHP404asset guards, optout and cache-key isolation. Fixtures are isolated; they do not substitute for a full WordPress environment.
- Native WordPress Plugin File Editor accepted all three saves. Fresh connector readbacks exactly match planned source; hashes in `source-manifest.json`.
- **42/42 anonymous functional/source HTTP checks passed**, preserving genuine404/noindex, body search route/validation, matching and no-result handling, special-character escaping, single header/footer and non404scope.
- **5/5 asset checks passed:** exactly seven removed; required header/cart/search/auth resources retained; normalShop still has Woo styles; cache key only on404; recovery design/search present.
- Browser: body search liquidchalk→correct single result; header popup search bands→correct product; account menu and desktop empty-cart popover render; at909CSSpx the compact header opened the full Customer Studio empty sidecart on demand and it closed correctly, with its design intact. Browser zoom restored100%/1363. Empty cart stayed unchanged; no purchase/order/refund/cart mutation submitted.
- No real-device/touch certification, PageSpeed score, CPU profile or browser resource waterfall is claimed. Browser's readonly harness does not expose the Performance resource/navigation API. Source/fixture proof plus actual first-use cart UI provide the lazy-start evidence.

## Timing limits

Initial404curlTTFB7.8s; paired baseline40410.5s, Shop11.4s, **staticCSS9.6s**. Afterward4045.76s andShop5.78s. The unrelated control also became faster, and even the static asset had a large baseline wait, so these measurements are confounded by connection/server variability. Do not attribute the entire difference to this code or claim a percentage load-time improvement. Underlying staging connection/server delay may still be noticeable; this task specifically removes demonstrated resource, background-cart and continuous-render work.

## Read-only health observations

### Fix now
No critical synchronous Site Health findings. PHP log last changed21November, before this task; no current PHP fatal established.

### Fix soon
SiteHealth recommends a persistent object cache and newer PHP;33plugin updates and a native-theme update were available. These are broader maintenance changes, not applied during this404task. SiteHealth reported a late scheduled event; the detailed46-event list showed no event over one hour overdue at inspection.

### For information
There are inactive plugins and the retained inactive Flatsome rollback theme. They were not removed. No unrelated settings or maintenance work was applied.

## Files and rollback

`before/` contains exact pre-change3sourcefiles, timing control and removedassetmetrics. `work/` is the deployed candidate; `after/` is server readback; compare hashes before replay. `check.mjs`, `fixture.php`, `test-results.txt`, `verify-functional.py`/`functional-verification.json` and `verify-assets.py`/`asset-verification.json` record actual checks. Local PHP checker uses the existing RG86 PHP-WASM packages; these are local tooling, not WordPress plugins.

Before resuming inspect issue90, current live source and other agents' changes. Roll back only these hunks from `before/`, not full files over later work. Remove404cache-key hook when restoring the original cart source. No data rollback needed. Leave issue/PR open for owner review; do not merge or publish production without separate authorization.
