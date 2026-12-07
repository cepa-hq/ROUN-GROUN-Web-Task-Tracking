# RG-112 — Production SEO and cache corrections

7 December 2026 (India). Live production corrections, recorded before changes in issue #112. Tracking PR #113. This report supersedes the unresolved robots/cache/sitemap findings in #110 / PR #111.

## Result

Production is publicly crawlable. Google PageSpeed SEO is now 100 on both mobile and desktop (previously 69). Google Search Console's new smartphone live inspection at 09:13:34 IST confirms crawl allowed, fetch successful and indexing allowed. Browser caching now covers the previously uncached MP4 and WOFF files. Shop occurs once across the current sitemaps.

This is verified technical SEO/cache work, not a guarantee that Google will index every URL or improve rankings immediately. Historical Search Console reports take time to update. The fresh performance scores were mobile 72 and desktop 91; this work does not claim those scores improved.

## Changes, reasons and exact scope

| Component | Before | Applied change | Reason |
|---|---|---|---|
| Production Rank Math → General → Edit robots.txt | Exact `User-agent: *` / `Disallow: /` custom override | Cleared custom text; native WordPress/Rank Math/Woo robots now runs | Staging crawl block had been copied to public production |
| Production LiteSpeed Toolbox | Old robots response cached | Purged `/robots.txt` only | Ensure corrected robots is delivered publicly |
| LiteSpeed Cache → Cache → Browser | Browser Cache OFF | ON; existing TTL 31557600 retained | MP4 and application/font-woff lacked browser-cache headers |
| Native LiteSpeed server rules | No plugin browser-cache block for the missing types | Plugin generated its standard NON_LSCACHE BROWSER CACHE block | Includes MP4/WebM/OGG and font MIME variants; no manual server/vendor patch |
| Rank Math → Status & Tools → Database Tools | Stale generated sitemap data, Shop twice with differing dates | Cleared 3 regenerable Rank Math transients | Existing source duplicate exclusion was correctly deployed but cached output was stale |
| Existing Roun Groun Performance plugin | v1.2.3 | v1.2.4; two filters in boot() and production_robots() method | Prevent recurrence of this exact staging robots override after migration |
| Staging | Same plugin v1.2.3; Browser Cache OFF | Identical v1.2.4 code and Browser Cache ON, same TTL | Keep future publication from reverting the code/cache correction |

The robots guard checks the configured home hostname, not a request Host header. It acts only on `roungroun.com` / `www.roungroun.com`, when WordPress `blog_public=1`, and only for the known two-line wildcard blanket block (case/line-ending whitespace tolerant). It preserves other settings, custom robots rules and staging blocking. It covers both option reads (including imported database state) and ordinary option saves. No public endpoint or database write on page load. Explicit WordPress Reading privacy and the `rgperf_production_robots_guard` opt-out remain respected.

Production and staging reloaded editor hashes both match the tested artifact:
`80eb317cf4a7632f39226a35a0aa90ec5b01934d61c601795e6a84853d065710`.
Before: `401525ae7a1b65c6a7c8187616017a89d25509ad83eaa6bc56f1ce032ae7a8af`.

## Verification

- PHP 8.2.35 parser passed for the complete updated plugin; production is PHP 8.2.36.
- 25 existing commerce/cache root-cause regressions passed, plus 14 new robots guard semantic checks. These cover production/www, staging/other hosts, explicit WP privacy, opt-out, custom rules, malformed/missing options and CRLF.
- Crawled 34 production routes: all 17 unique sitemap URLs, account/checkout/cart/feedback/request routes, dynamic APIs, and deliberate missing pages. Public sitemap URLs have successful responses, single correct production canonical, index permission, title and description; no staging URLs, broken absolute font paths, old Flatsome shortcodes or invalid JSON-LD syntax were found.
- Both `/404/` and an invented missing URL return genuine HTTP404.
- All 12 critical font/icon/logo/poster/video assets load with correct MIME and public browser cache `max-age=31557600`; valid partial-content responses retained for media/fonts.
- 43/43 final read-only SEO/cache checks passed. Repeated cache-boundary, noindex, redirect and environment tests are recorded in verification.json and cache-recheck.json. No checkout, payment, order, email, refund, price or stock mutations were used.
- Production homepage and Shop HIT; dynamic customer/API responses private/no-store. Native fresh Buy Now token and cache-boundary code preserved; the current changes do not alter those handlers.
- Existing page-cache, Memcached object-cache and Woo/session exclusions retained. REST cache OFF, ESI OFF, no forced public cache URIs, serve-stale OFF. WordPress production Reading indexing remains enabled.

### Fresh Google-hosted PageSpeed

Report: https://pagespeed.web.dev/analysis/https-roungroun-com/olwjnbhct12upx5b7hw29y?form_factor=mobile

| Metric | Mobile | Desktop |
|---|---:|---:|
| SEO | 100 | 100 |
| Performance | 72 | 91 |
| Accessibility | 93 | 93 |
| Best Practices | 100 | 100 |
| First contentful paint | 1.4 s | 0.3 s |
| Largest contentful paint | 6.9 s | 1.5 s |
| Total blocking time | 60 ms | 60 ms |
| Layout shift | 0.001 | 0.002 |

The mobile cache opportunity dropped from about 995 KiB to 2 KiB. The residual entries are Google's Tag Manager `/a` analytics requests, outside the website's cache configuration; telemetry requests should not be cached as static assets. Desktop has no cache-lifetime opportunity displayed. Scores vary with lab conditions, and long-lived browser caching mainly benefits repeat visits. Mobile hero-video LCP, HTML delivery latency, unused JS/CSS and accessibility findings remain separate performance/design work; no design or tracking functionality was removed to raise a score. There is no real-user CrUX dataset yet.

### Search Console

Fresh live homepage test: crawl allowed Yes, page fetch Successful, indexing allowed Yes, canonical https://roungroun.com/. Sitemap index was already submitted and successful, last read 6 December; its historical 18-entry count will update to the public 17-entry set after recrawl. No unnecessary duplicate submission or indexing request was made.

Previously reviewed historical exclusions include legitimate account/search/action URLs, redirects, canonical variants, feeds and staging blocking. Preserve these exclusions. Product snippets and merchant listings each show six valid products and no invalid items; no manual actions or security issues were found in the preceding audit. The three legacy WordPress sitemap URLs correctly redirect to their current Rank Math equivalents; their historical submissions are not broken. Three public policy pages were historically discovered/not indexed; crawling is now permitted, but Google decides when/whether to index them.

## Publication safeguards

1. Keep this v1.2.4 Performance plugin in staging and production. Do not overwrite newer unrelated agent changes when publishing.
2. Preserve environment differences: staging remains crawl-blocked; production Reading must allow indexing and production robots must not block `/`.
3. Browser Cache must remain ON. After migration, use the existing plugin to regenerate server rules if needed; confirm MP4 and WOFF headers publicly.
4. After a deployment changing sitemap filters or importing old caches, use Rank Math's native transient clear and verify the public sitemap set. Do not keep stale generated XML merely because PHP source matches.
5. Verify public cache HIT and customer/API private/no-store boundaries again after a full database/server migration. Purge affected public URLs, not customer data or business records.

## Rollback

- Source guard: restore the archived performance-before.php only if no later agent changes exist, or remove just this patch and restore version 1.2.3. Do not deactivate the entire Performance plugin just to undo this guard because it contains other unrelated improvements.
- Browser cache: turn the existing Browser Cache setting OFF to undo native server browser rules; retain other LiteSpeed settings. Already cached browser assets require versioned URLs when their bytes change.
- Sitemap transient clearing needs no rollback; Rank Math regenerates it. No SEO metadata was deleted.
- Restoring production's old blanket robots block would deliberately stop crawling; it is not a recommended rollback. If intentional maintenance privacy is needed, use the explicit WordPress privacy setting.

No new plugins, bulk plugin updates, URL slug changes, policy wording changes or commerce records were introduced. An older inactive Elementor licence notice, pending vendor updates and a late optional LQIP task are maintenance observations from the prior health audit, not proven causes of the corrected SEO/cache faults; they were not changed speculatively.

## Validation clarification

The initial harness reported 41/42 because it followed a native one-result WooCommerce search redirect and incorrectly expected the destination product to be noindex. Inspection confirmed the destination is the correct canonical, indexable product; the actual branded results route with `rghc_results=1` remains `follow, noindex`. No website change was needed. Final verification.json records both passing behaviors (43/43), and verify.py now tests the real results route separately. verification-initial.json retains the original diagnostic for transparency.
