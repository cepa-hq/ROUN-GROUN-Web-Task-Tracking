# RG-118 product first paint on staging

Deployed December 8, 2026 IST on `testarea.roungroun.com`. The only edited PHP file is `wp-content/plugins/roun-groun-performance/roun-groun-performance.php`, updated from 1.4.3 to 1.5.6. This tracker contains the original and deployed files and sanitized evidence. No plugin was installed. `roungroun.com` served as a read-only benchmark.

## Changes and reasons

| Area | Code or setting | Reason |
| --- | --- | --- |
| Parsing and shared assets | `RG_Site_Delivery::register`, `product_script_groups`, `blocking_script`, `style`, `trim` | The prior product response inlined shared CSS and JavaScript ahead of the body. Keep the initial Studio styles in the head, print dependency-ordered Woo and WordPress scripts in the footer, and load secondary styles without blocking first paint. Radius gallery icons no longer require loading the Dashicons stylesheet on guest products. Other dependencies may still request it, including the signed-in toolbar. |
| Hero and gallery | `product_image_size`, `product_image_sizes`, `early_resources`, `gallery_image`, `gallery_asset`, `activate` | Match the responsive preload to the first image on all six current products. Register an uncropped 600 px size for future uploads and generate the missing derivative for 86 existing image attachments. Keep other slides on their existing thumbnails until visible, including after Woo variation changes. Reserve the Studio image carousel's square geometry and retain the original image metadata. The Radius script adapter applies only to the reviewed vendor hashes. |
| Variations | `variation_threshold` | Use WooCommerce's built-in AJAX variation lookup above six combinations and preserve native price, stock and selection handling. This removes the large inline payload for the Drop-Set Pin product. |
| Font delivery | `shared_product_medium_font`, `footer_assets`, `style` | Reuse a single URL for the verified byte-identical Geist Medium font. Retain the existing weight and rendering. |
| Guest product HTML | `RG_Commerce_Cache::public_product_ttl`, LiteSpeed Crawler settings | Extend LiteSpeed's one-hour public default to eight hours on eligible guest product GETs. Keep existing inventory and price purge hooks, WooCommerce sale-boundary handling and cache exclusions for users, carts, sessions, previews and query strings. Configure the guest crawler with the product sitemap and a six-hour interval, and warm all six public product URLs. |
| Staging analytics | `staging_ads`, `staging_product_tags` | Keep duplicate testing traffic out of the live Google Ads destination and prevent the copied live GTM container from loading on staging products. The existing data layer and Merchant Center integration are retained. Settings are unchanged in the database. Production tracking is outside both guards. |

The crawler's host load limit remains 25. The dashboard reported load above that limit when checked, so successful automatic warming is unverified. Ordinary anonymous requests returned LiteSpeed and CDN hits. Edge-cold requests varied by region and origin state. The longest cold upstream sample was 4.12 s on the Beach Tote, followed by a CDN hit and a later 230 ms edge-miss origin hit. The CDN response hides the native TTL header, so these checks verify cache reuse, while the eight-hour value was verified in code.

## PageSpeed checks

Lighthouse 13.7.0 on December 8. None of the twelve final mobile and desktop reports flagged document request latency or render-blocking requests.

| Staging product | Mobile | Desktop | Mobile Speed Index | Mobile LCP |
| --- | ---: | ---: | ---: | ---: |
| Drop-Set Pin | 94 | 100 | 3.54 s | 2.70 s |
| Resistance Bands | 98 | 100 | 2.82 s | 2.03 s |
| Liquid Chalk | 99 | 99 | 2.91 s | 1.65 s |
| Safety Whistle | 98 | 100 | 1.90 s | 2.33 s |
| Camping Stove | 98 | 100 | 2.57 s | 1.88 s |
| Beach Tote | 94 | 100 | 2.40 s | 2.95 s |

The Drop-Set Pin's staged compressed response decreased from 263,149 bytes to 110,530 bytes, and its head decreased from 495,699 to 179,232 decoded bytes. The final mobile PageSpeed filmstrip shows the product in its first frame. The staged mobile Speed Index moved from 4.13 s to 3.54 s and first contentful paint from 2.23 s to 1.42 s. The sampled production report measured 7.94 s and 2.15 s, respectively. Before the analytics staging guard, staging 1.5.3 already cleared both audits on three products. Production still serves its marketing tags, so the final staging scores include a workload difference. PageSpeed laboratory runs also vary separately from real-user measurements.

Remaining PageSpeed opportunities include browser cache headers on static fonts and assets, unused portions of Swiper and WooCommerce CSS, and some oversized image renditions. During the final regression check, a keyboard slide change replaced its thumbnail with the full rendition, the Drop-Set Pin color changed to green, and native availability and purchase controls remained enabled. The signed-in Orders template rendered at desktop width, with no horizontal overflow. No private order information was recorded. Earlier in the iteration, 54 mobile and desktop layout checks completed with HTTP 200 and no horizontal overflow. Twelve anonymous HTTP responses on the final version were Brotli-compressed HTTP 200 without redirects, and all six first-image preloads matched their rendered image candidates.

## Rollback on staging

1. Before editing, compare the installed PHP file with `performance-after.php` or its SHA-256 recorded in `evidence.json`. Preserve and reconcile any work landed after this deployment.
2. Restore `performance-before.php` to the plugin's main PHP file if the complete RG-118 rollback is needed. WordPress restores the previous runtime behavior as soon as the file is saved.
3. Restore LiteSpeed Crawler to Off, set the interval to `302400`, and clear the Custom Sitemap URL. Keep host limits and guest-only role and cookie settings as found.
4. Purge and warm the six public staging product URLs. The additional image derivatives can remain on disk.

Future WordPress, WooCommerce or Radius updates should be followed by a first-image preload check and a gallery test with a variable product. Any production rollout should collect its own PageSpeed reports with live measurement enabled and confirm origin and edge cache settings in the production environment.
