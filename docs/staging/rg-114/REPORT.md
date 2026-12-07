# RG-114 — Staging speed optimization

7 December 2026 (India). Implemented on https://testarea.roungroun.com/.

The existing Performance plugin is now **1.3.2**. Home Studio retains version 1.2.6 with its reviewed hero-start JavaScript change. No plugins were installed. Production was not changed in this task.

Task ledger: [Issue #114](https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/114). Review: [PR #115](https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/pull/115). Branch: `agent/codex-site-speed/rg-114`; base `ff256000f810d06e2db68bfae0105044153c7606`. Final source checkpoint: `429d93139293c307b2640ea066496a5c90cb3444`. This repository records native staging changes and does not deploy the website when merged.

## Measured result

Google-hosted Lighthouse 13.6.0, emulated Moto G Power, Slow 4G, initial page load. Scores are individual lab samples, not field Core Web Vitals or guarantees for every device. The four shared-page measurements precede the last product-only adapter; their delivery implementation is unchanged by that adapter. The final product implementation was measured twice.

| Page | Mobile before | Mobile after | LCP before | LCP after |
| --- | ---: | ---: | ---: | ---: |
| Home | 87 | 99 | 3.92s | 1.80s |
| Shop | 69 | 86 | 4.75s | 1.59s |
| Drop-Set Pin product | 49 | 81–88 | 11.55s | 3.00s in both repeats |
| Privacy policy | 68 | 89 | 4.77s | 1.43s |
| Account sign-in | 75 | 88 | 1.73s | 1.70s |

The tested product's repeated mobile LCP improved approximately **74%**: 11,552ms → 3,002ms. Both repeats kept the same 3,002ms LCP; their TBT varied 407→175ms and scores 81→88. The initial 1.3.1 CSS-only result was inconsistent (2.856–9.231s) and is not the final claim.

| Page | Desktop before | Desktop after | LCP before | LCP after |
| --- | ---: | ---: | ---: | ---: |
| Home | 97 | 95 | 1.25s | 0.45s |
| Shop | 77 | 85 | 0.42s | 0.48s |
| Drop-Set Pin product | 97 | 96–98 | 0.92s | 0.56–0.70s |
| Privacy policy | 96 | 96 | 0.38s | 0.44s |
| Account sign-in | 82 | 99 | 0.85s | 0.46s |

Desktop scores vary with script blocking. Home desktop score moved 97→95 despite earlier LCP. Shop mobile TBT rose 56→513ms while its FCP/LCP fell 4.753→1.593s. Existing main-thread and third-party work remains; this is not a claim that every individual metric improved. No tracking or consent behavior was removed to raise scores. Raw calculator metrics and report URLs are in `browser-verification.json`.

## Actual code changes and reasons

Only these two live source files changed in RG-114:

1. `wp-content/plugins/roun-groun-performance/roun-groun-performance.php` — existing plugin 1.2.4→1.3.2, adds `RG_Site_Delivery` and registration. Context-specific, bounded critical CSS stays in its original cascade/media position; relative URLs become absolute. Hidden/dialog styles load in parallel with native no-JavaScript fallback. Unknown assets, native visible Woo forms and payment scripts retain their delivery. Owned SVG-based frontends omit the emoji polyfill; countdown assets are trimmed only when there are no published campaigns. Only proven custom Wishlist and Checkout screens omit the unused native YITH UI root; its backend and the custom transport remain.
2. `wp-content/plugins/roun-groun-home-studio/assets/home.js` — removes its explicit idle/700ms preview-start delay; starts at the next animation frame after visibility observation. Reduced motion, offscreen pause, full film and existing controls remain.

Additional changes inside the Performance file:

- Native password scoring is requested on native new-password interaction instead of every window load. The native scorer and validation remain; guarded submission waits for it and fails closed on loading failure. Ordinary login does not request the scorer.
- Radius asset versions use stable file metadata instead of per-request timestamps, allowing reuse across products.
- The featured image gets eager/high priority; other gallery frames retain native full-image/zoom/srcset data and receive lazy/async hints.
- The loading-state first frame outranks Radius's blur/gray selectors and clears their filter. Initialized gallery styles remain native.
- Radius unnecessarily rebuilt an identical gallery during initial default-variation resolution. A fixed-source adapter now preserves the existing DOM when every image, full-size URL, caption, dimensions, responsive attributes and thumbnail match. Different colors/media/metadata, grids and unknown cases use native rebuilding. Native initialization, loading events and first-slide reset remain.

The adapter accepts only the two reviewed vendor hashes pinned in source. It writes a public static JS asset atomically under `wp-content/uploads/roun-groun-delivery/`, using a content hash in its filename. There is no new PHP endpoint. Unreadable sources, unknown vendor bytes, unavailable uploads or failed file writes fall back to the original script. Script dependencies, attributes and CSP delivery remain handled by WordPress. Vendor files are unchanged.

Actual deployed generated asset: `radius-727c16bf8dbc38e9f348f33c.js`, 11,678 bytes, SHA256 `727c16bf8dbc38e9f348f33c42cead64f751344103d7d1b21275f6107889fd9a`. HTTP 200, JavaScript MIME, exact match to the tested compilation; see `compiled-asset-verification.json`.

## Deployment and verification

Plans and scope changes were published in Issue #114 before editing. Live Performance source was read before each save. Native WordPress editor changes were checked against the expected full source, saved successfully, then read back exactly. The final 41,144-character source matches the committed checkpoint. Page cache was purged using native staging APIs; object cache remained enabled.

An initial after-crawl exposed old cached HTML despite installed 1.3.0 code. Those mixed-cache measurements were not treated as final. Ordinary URLs were then re-fetched without cache-bypass parameters, warmed and checked for new delivery markers. The final compiled script is shared across all six product families.

Passed verification:

- **42 HTTP routes** covering every sitemap page/product/category plus search, cart/checkout, login/account endpoints, requests, feedback, 404 and live APIs. Expected 404/401/405 results remain expected. Titles, final URLs, headings, SEO metadata, structured data, fresh Buy Now markers and hero markers match the baseline.
- All four policy pages have identical normalized wording before and after.
- **66 responsive checks**: 27 routes at 390px and 1280px, plus six representative page families at 320px and 768px. No load errors or horizontal overflow. Two initial compact-view reads raced navigation and were repeated with heading/URL confirmation before recording final results.
- **65 distinct regression checks**: 25 PHP delivery, 11 password/security loading, 18 gallery-preservation and 11 static-adapter checks. Full PHP syntax passed with PHP 8.2.35 WebAssembly. Both compiled JavaScript forms passed Node syntax checks. No strength-rule or server-validation changes.
- **17 protected route/API cache checks** retain private/no-store and dynamic responses. Shared catalogue data, account, checkout, requests and feedback remain excluded from public HTML/API caching.
- Desktop quick look opens/closes. Mobile Search for `bands` returns exactly the resistance-bands result. Gallery photo selection and GREEN variation render correctly; the original first image retains eager/high hints after Swiper initialization, proving it was preserved. The seven Orders categories render; Pending payment, Completed and Processing views were opened after the owner's explicit permission. No order details were exported.
- Core Site Health: **20 good, 4 recommended, 0 critical**, with page cache, object cache and OPcache detected. Its server-local cached homepage median was 9ms; this is not customer page-load time.

Orders were initially blocked by automatic browser approval review. The owner explicitly allowed signed-in Orders verification; it then completed normally. No orders, payments, refunds, emails, account changes, inventory or feedback submissions were created or changed.

## Limits and remaining work

Physical Safari, Firefox, iOS and Android testing was not performed. Responsive iframe timings use a signed-in, unthrottled desktop browser with warm assets; nested-frame FCP is often unavailable and zero values must not be interpreted as instantaneous paint. Hosted account measurements are the guest sign-in page, not a private-account performance certification.

The native image enlargement link has no PhotoSwipe script/root in this installation, also absent from the baseline script inventory. It was not counted as a passing lightbox test. Photo selection and variation changes passed.

Current maintenance recommendations remain plugin/theme updates and inactive items, PHP 8.2.36 below the recommended 8.3, and a late LiteSpeed LQIP scheduled event. These were not bundled as unmeasured vendor upgrades. The PHP log has an existing recurring cron-save error at 14:06 UTC, before the final source updates; no later code fatal was observed during final checks. Staging's intentional robots block remains, so its Lighthouse SEO69 is expected. Production indexing settings were not changed.

## Reproduce and rollback

Source snapshots, checksum JSON, forward patch and reverse patch are adjacent. Apply patches only after checking the current native source and coordinating scope; do not overwrite another agent's changes. The known public Radius sources used in adapter tests are identified by hashes in the Performance file. The portable adapter harness uses `@php-wasm/universal` and `@php-wasm/node-8-2` 3.1.66. Its source/tests paths have optional `RG114_SOURCE` and `RG114_PHP_TESTS` overrides; gallery fixtures contain public product metadata only.

To roll back just this task, restore Performance 1.2.4 and the Home Studio `home-before.js` snapshot, or apply `rollback.patch` to matching sources, then purge native page/CDN cache and verify ordinary URLs. This preserves earlier RG-108 commerce/cache and RG-112 production robots fixes already in 1.2.4. The hash-named static JS becomes unreferenced after rollback and should remain while old cache references expire. Disabling the entire Performance plugin also disables older fixes and is not the preferred scoped rollback.

PR #115 and Issue #114 remain open for owner review. No merge or production publication was performed.
