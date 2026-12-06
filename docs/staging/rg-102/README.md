# RG-102 · Staging homepage loading speed

Implemented on 6 December 2026 by Codex for the Roun Groun staging homepage (WordPress page 17). This repository records the deployed changes. The website is managed separately in WordPress. Production publication is a separate owner decision.

## Changes and reasons

| Location | Change | Reason |
| --- | --- | --- |
| Home Studio, `includes/home-performance.php`, poster preload and homepage shortcode output | Serve a 909,196-byte H.264 background preview, a 15,310-byte WebP poster, and 320px alternatives for the tote and bands activity cards. Retain both original 550px candidates and the full film. | The former preview alone transferred 1,895,226 bytes. A single poster URL now serves the preload and video. |
| Same file, header and footer | Reuse the same 11,892-byte transparent WebP wordmark for both instances, lazy-load the footer wordmark and consolidate byte-identical Geist fonts. | Save image bytes and avoid fetching five font URLs for two distinct files. |
| Same file, WordPress enqueue and style hooks | Let WordPress schedule jQuery and the listed WooCommerce dependencies in the footer. Start the two guest account-dialog stylesheet downloads without blocking first paint, then activate them in their original cascade positions. Preserve the non-JavaScript stylesheet fallback. Only trim timer assets when the timer post type is available and has no published campaign. | Keep interactive shopping and account features available while prioritizing the visible homepage. |
| Staging document root, named `RG-102 homepage static assets` section in `.htaccess` | Set a 30-day browser freshness lifetime for the exact preview and two font filenames. Use the first eight characters of the preview's content hash in its homepage URL. | Some CDN copies still returned the earlier cache metadata. The versioned preview returned the intended cache header on HTTP 206 as well as HTTP 200. |

The PHP substitutions match the known original filenames and check each WordPress attachment and local file. Custom replacements selected by the site editor continue through the ordinary rendering path. `home-performance.patch` applies to the existing Home Studio plugin directory. `home-static-cache.conf` contains only the managed static-file snippet.

## Measurements

Google PageSpeed Insights, Lighthouse 13.6.0, final versioned preview. Staging had no real-user field measurements.

| Device | Performance | First Contentful Paint | Largest Contentful Paint | Total Blocking Time | Speed Index | Layout shift |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Mobile | 92 | 1.50 s | 1.80 s | 259 ms | 3.86 s | 0 |
| Desktop | 81 | 0.37 s | 0.42 s | 404 ms | 1.45 s | 0 |

[Final mobile report](https://pagespeed.web.dev/analysis/https-testarea-roungroun-com/g0b83fwzqwkryhpbayy367?form_factor=mobile) · [Final desktop report](https://pagespeed.web.dev/analysis/https-testarea-roungroun-com/g0b83fwzqwkryhpbayy367?form_factor=desktop)

Earlier implementation checkpoints scored 97/98, 95/79 and 89/87 (mobile/desktop). Cached responses varied by CDN edge. The final test estimated 73 KiB of remaining cache-lifetime savings on both devices, down from roughly 998 KiB on mobile. The slower desktop trace identified Google Tag Manager, Ads and Analytics scripts among its longest tasks. Tracking and attribution remain active. Google also flags shared styles, smaller image opportunities and unused portions of third-party scripts.

Comparable cold-load Lighthouse 12.8.2 runs used one pre-change baseline and the median of three post-change runs, before the final cache-key-only edit. Repeat visits use a different cache path.

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
| --- | ---: | ---: | ---: | ---: |
| Transferred bytes | 3,086,769 | 1,964,317 | 3,096,022 | 2,137,987 |
| First Contentful Paint | 2.02 s | 1.76 s | 0.52 s | 0.43 s |
| Largest Contentful Paint | 2.27 s | 2.22 s | 0.72 s | 0.54 s |
| Total Blocking Time | 366 ms | 477 ms | 14 ms | 19 ms |
| Speed Index | 14.54 s | 11.51 s | 3.49 s | 4.05 s |
| Performance | 78 | 78 | 91 | 91 |

## Verification

- Compared public HTML with baseline. All 326 visible text fragments, 82 link destinations and 34 button labels matched.
- Compared mobile and desktop full-page captures. Both the page dimensions (412 × 6912 and 1350 × 5437) and the hero video's bounding rectangles matched. Animated frames vary over time.
- Opened the full film and confirmed it used the original source. Verified the versioned preview played, and a byte-range request returned HTTP 206, 1,024 bytes and `Cache-Control: public, max-age=2592000`.
- Tested live product search, opening the cart, product Quick Look, category filtering and reset, and the FAQ. The camping filter returned three products. The full catalogue showed six.
- Both guest account styles returned HTTP 200. A separate anonymous tablet Lighthouse pass at 820 × 1180 recorded both as active stylesheet links. The cart and account routes retained private, no-store responses.
- Verified the final staging PHP through an independent server read and reconstructed it from the committed patch. Original SHA-256 `e563eeaf211b656bce0dfd728c931ea547ac92c0aee01de3df3f1a9b329e4589`. Final SHA-256 `f6f60c89b18ae5e48796450cb584af9c86e519e321b480ed6cc9540dfd02fad6`.

## Media to carry forward at publication

| Staging attachment ID | Filename | Bytes |
| ---: | --- | ---: |
| 1693 | rg-home-header-logo.webp | 11,892 |
| 1694 | rg-home-product-3-320.webp | 11,424 |
| 1695 | rg-home-product-4-320.webp | 10,918 |
| 1696 | rg-home-preview-light.mp4 | 909,196 |
| 1697 | rg-home-film-poster.webp | 15,310 |

A future production release needs these media files and their attachment references, the PHP change, and the three-file cache rule. For a selective migration, map the five IDs by verified filename on the destination. Use a new cache version when replacing the preview bytes. Production release and live analytics-event validation are outside this staging task.

## Rollback

Reverse only `home-performance.patch` in the Home Studio directory after checking for subsequent edits. Remove only the block bounded by `# BEGIN RG-102 homepage static assets` and `# END RG-102 homepage static assets`. The earlier plugin assets and original full film are still present. Retaining the five unused media attachments is safe. Recheck the anonymous homepage, film, search and cart after rollback.
