# RG-110 — production post-publication audit

7 December 2026, India. Production: https://roungroun.com/. Read-only audit requested after the owner published staging. No production settings, code, stock, prices, orders, payments, emails, customer records or Google indexing submissions were changed. The WordPress connector remains bound to staging; production admin evidence was read through the signed-in native browser.

## Verdict

The recent cache and homepage code migrated correctly, and public/private cache boundaries work in the observed responses. Production does **not** receive an SEO all-clear: Rank Math's saved custom robots rule still blocks the whole public website, and a duplicate Shop sitemap entry remains. The principal remaining speed problem is mobile hero-video LCP, not a failed migration of the render-blocking fix.

## Fix now

### Production's saved robots rule blocks all crawling

Rank Math → General Settings → Edit robots.txt contains:

```
User-agent: *
Disallow: /
```

WordPress → Reading → “Discourage search engines from indexing this site” is **unchecked**. Changing that checkbox alone therefore does not solve this saved Rank Math override. Public robots.txt returns the same blocking text both from a cached response and from a fresh cache-MISS query variant. Google PageSpeed identified robots.txt line 2 as the homepage's crawl-blocking directive and scored SEO 69 on both devices.

Important conflicting evidence: Search Console's stored homepage record says indexed, and its live Google Inspection Tool smartphone test at 03:17 UTC on 7 December returned successful fetch, crawl allowed Yes and indexing allowed Yes. A fresh public robots check at 03:18:49 UTC still returned Disallow: /. Different robots caches are a possible explanation; this was not established. The inspection pass does not make the explicitly saved and publicly served block safe. Existing indexed pages have not been shown to disappear immediately.

Concrete correction for approval: preserve the existing value in this report, then clear production's custom Rank Math robots text so WordPress/Rank Math/WooCommerce generate their normal dynamic crawler rules and sitemap declaration. Preserve private-page noindex and all authentication. Verify the generated result first, clear the affected robots/page cache and recheck canonical public robots.txt without a query string. Keep staging blocked. Future promotion must preserve environment-specific visibility settings and fail verification if production serves a site-wide disallow; do not remove staging's protection to solve this production problem.

## Fix soon

### Mobile hero LCP remains slow

Fresh **Google-hosted PageSpeed Insights** report, captured 7 December 2026 at 08:24 IST (02:54 UTC). One lab run per device; these are not field Core Web Vitals:

| Metric | Mobile, Slow 4G Moto G Power | Desktop |
|---|---:|---:|
| Performance | 74 | 94 |
| First Contentful Paint | 1.4 s | 0.3 s |
| Largest Contentful Paint | 5.7 s | 1.2 s |
| Total Blocking Time | 70 ms | 40 ms |
| Cumulative Layout Shift | 0.001 | 0.002 |
| Speed Index | 5.5 s | 1.8 s |
| Accessibility | 93 | 93 |
| Best Practices | 100 | 100 |
| SEO | 69 | 69 |

Mobile report: https://pagespeed.web.dev/analysis/https-roungroun-com/yznjeqixwh6gwtguvewp1q?form_factor=mobile

Desktop report: https://pagespeed.web.dev/analysis/https-roungroun-com/yznjeqixwh6gwtguvewp1q?form_factor=desktop

The mobile LCP element is video#hero-video. Its observed breakdown showed 340 ms TTFB, 2270 ms resource-load delay, 1200 ms load duration and 40 ms render delay. Those observed diagnostic components are not the same simulation as the rounded 5.7 s scored LCP, so do not sum them as if they were. The optimized 909196-byte preview, 15310-byte poster and original 9356360-byte faststart film all resolve correctly on production. Improve video/poster discovery and loading priorities while preserving the approved appearance and playback behavior; do not treat JavaScript blocking or hosting as the sole cause.

PageSpeed also reports ~995 KiB of browser-cache opportunity. Range responses for the three referenced Geist WOFF URLs and two MP4 files have no explicit Cache-Control or Expires. Their signatures and MIME types are valid; this is a cache-header issue, not missing fonts/media. PNG/WebP and the inspected WOFF2 files receive seven-day static caching. LiteSpeed's Browser Cache toggle is OFF even though page and object caching are ON. Configure appropriate long-lived static caching with versioned asset URLs; never extend that policy to live commerce APIs or customer pages. Other opportunities: ~215 KiB unused JS, ~28 KiB unused CSS, ~41 KiB image savings and 22 non-composited animated elements in the mobile run.

Local CLI Lighthouse could not load production reliably (ERR_EMPTY_RESPONSE); its failed outputs were excluded. All scores above come from the valid Google-hosted report. PSI and Search Console have no available real-user Core Web Vitals dataset for this site.

### Duplicate Shop sitemap entry persists

Public XML contains Shop once in page-sitemap.xml and once in product-sitemap.xml, with different modification dates. Staging currently has zero page-sitemap entries for Shop and one product-sitemap entry, as intended. Production's Shop-gallery source is byte-identical to staging and includes RG-86's duplicate-entry filter. Both canonical and fresh-query production page-sitemap requests still include Shop and report uncached/no-store responses. Investigate Rank Math's internal sitemap cache or filter execution, refresh sitemap data and verify one Shop entry; replacing the already-correct source file is not justified by this evidence alone.

### Operational maintenance

Production Site Health is Good: 34 passed tests, zero critical items, four recommendations. The late scheduled hook is litespeed_task_lqip. Other recommendations are inactive plugins, inactive themes and PHP 8.2.36. The dashboard has 33 plugin updates and one theme update; it also shows an inactive Elementor licence. Schedule a tested maintenance pass rather than bulk-updating production during this verification. Internal loopback page-cache response median was 4 ms; that is not an international visitor's TTFB.

Production PHP error-log history and the full raw WP-Cron schedule were not obtained: the available connector is staging-only. The cron finding above is from production Site Health. No claim is made that all email/payment/return automations were exercised.

## For information: passed migration and SEO checks

- Independently read production source and SHA256-matched it to staging for the Performance main file, Product Studio Buy now, Home Studio home-performance.php and Interface Studio shop-gallery.php. See production-admin-evidence.json. Both RG-108 fixes and RG-102/RG-104 homepage delivery changes are present.
- LiteSpeed page cache ON; REST cache OFF; public/front-page TTL 3600 s; private TTL 1800 s; live REST/customer routes and rest_route query key excluded; ESI OFF; Memcached ON with Connection Test Passed. The saved values match staging's intended configuration.
- Public homepage/shop serve LiteSpeed HIT. Cart, checkout, account, survey and live catalogue/Store APIs are private/no-store in the observed routes. Survey context rejects unauthenticated requests with 401. The fresh-token handler rejects GET with 405 and is deployed exactly as tested in staging. No real cart addition or Buy now transaction was performed on production.
- Homepage HTML includes five inlined initial-style blocks and nine parallel-style links, with the normal no-JavaScript fallbacks. Counting stylesheet tags inside noscript as active render blockers would be incorrect.
- Inspected 34 public/utility/API URLs, including all 17 unique sitemap URLs. Expected protected/error statuses were preserved. Missing pages and /404/ return real HTTP 404 and noindex.
- All six products expose the fresh Buy now script. Current product HTML has no old Flatsome shortcodes. JSON-LD parses; the inspected weight/dimension corrections are present, including the drop-set pin at 0.07 kg, whistle at 0.02 kg and combined band weight 0.108 kg distinct from package weight.
- Canonicals and inspected Open Graph URLs use production; no staging-domain references were detected in the inspected pages. HTTP/www variants resolve to the HTTPS non-www homepage. Private customer/request/search utility pages retain noindex.
- The current bright 512 px organization logo, 32/192 px browser icons and 180 px Apple icon all return valid PNG data. Twelve referenced font/icon/hero assets tested successfully with valid file signatures. No migrated filesystem font URLs were detected.
- Public GA4 G-5N13BL88FK, GTM-KL2B7P56 and Ads AW-11510413241 identifiers are present. This establishes deployment presence, not successful purchase conversion delivery or backend account-link verification.
- Privacy Policy's actual document title is **Privacy Policy | Roun Groun**. An early parser mistakenly replaced it with a nested SVG title, “Roun Groun animated privacy shield”; this false positive was corrected in the audit record and communicated. No page fix is required.

## Actual Google Search Console status

Read the verified domain property directly; Rank Math's own analytics screen currently prompts for its account connection, which is a separate integration.

Latest Page Indexing report is dated **4 December 2026**, before publication verification: 14 indexed, 27 not indexed. The seven exclusion reasons were inspected rather than treated as 27 defects:

| Exclusion | Count | Finding |
|---|---:|---|
| noindex | 10 | Login/account/search and historical cart-action URLs; intentional |
| Redirect | 3 | HTTP/www variants; expected |
| Proper canonical | 3 | Filtered homepage query variants; expected |
| Other 4xx | 1 | admin-ajax rest-nonce utility; not a product/page indexing problem |
| robots.txt | 1 | testarea staging homepage; expected historical staging block |
| Crawled, not indexed | 6 | Uncategorized archive, feeds and wishlist; do not need indexing |
| Discovered, not indexed | 3 | Returns, Shipping and Terms public policy URLs; monitor after crawler-rule correction |

Google reports six valid product snippets and six valid merchant listings, zero invalid in each; two valid breadcrumb items, zero invalid. Manual Actions and Security Issues both say No issues detected. HTTPS report shows 13 HTTPS and zero non-HTTPS URLs. The current sitemap index was read successfully on 6 December, discovering 18 entries; three older WordPress sitemap submissions remain in history. Those older entries are not evidence of a new publication failure.

The homepage's stored inspection says URL is on Google. Its conflicting live test is recorded above and in google-search-console.json. No Request indexing, Validate fix, sitemap submission or search-account setting was triggered.

## Recommended approval order

1. Correct the production custom robots override, verify generated production rules and preserve staging's block; retest Google access and public cache behavior.
2. Refresh/investigate the duplicate sitemap result, then verify current sitemap contents and policy URLs.
3. Improve static MP4/WOFF cache headers and hero LCP in staging, preserving design and commerce behavior; publish only after comparison tests.

This report records verification results. It does not authorize or apply those changes automatically.
