# RG-121 staging performance pass

Deployed December 8, 2026 IST on `testarea.roungroun.com`. The production site supplied a read-only crawl-policy reference. Performance is 1.5.8. Home Studio retains its existing version because only a PHP delivery include changed. `delivery.patch` contains the two live PHP changes, and `evidence.json` has the source checksums and results.

| File | Change | Reason |
| --- | --- | --- |
| `wp-content/plugins/roun-groun-performance/roun-groun-performance.php` | `shared_font`, `shared_font_css`, `footer_assets`, `style`, `early_resources` | Serve each known, byte-identical regular and medium Geist font from one URL across the header, catalogue, product styles and footer. Validate the source and shared file hashes before rewriting. Keep independent semibold and bold font assets. |
| `wp-content/plugins/roun-groun-performance/roun-groun-performance.php` | `commerce_script_groups`, `register`, `blocking_script` | Reuse WordPress footer loading on the Home Studio homepage and the custom Shop and category archives. Removes about 101 KB of inlined jQuery from each page response while preserving registration and dependency order. |
| `wp-content/plugins/roun-groun-performance/roun-groun-performance.php` | `start_woo_snapshot`, `finish_woo_snapshot` | Suppress repeated Radius markup emitted as native WooCommerce reset snapshots. Woo's reset loader requires a classic gallery root, which this markup does not contain. The scope is the matching Radius Swiper template inside the main variable product summary. Unknown output and classic galleries pass through. Radius still controls the live gallery and variation reset. |
| `wp-content/plugins/roun-groun-home-studio/includes/home-performance.php` | `footer`, `resources`, `RGH_Home_Initial_Styles::render` | Apply the same shared font URLs to Home Studio's inlined CSS. Keep its previous fallback if the shared helper is unavailable. |

## Measured results

| Route | Decoded HTML before | Decoded HTML after | Mobile score before | Mobile score after | Desktop score after |
| --- | ---: | ---: | ---: | ---: | ---: |
| Home | 480,559 B | 377,801 B | 97 | 96, repeat 94 | 98 |
| Shop | 417,079 B | 314,247 B | 99 | 99 | 100 |
| Drop-Set Pin | 403,273 B | 360,624 B | 99 | 99 | 100 |
| Account entry | — | — | 100 | 98, repeat 96 | 98 |

Shop first paint improved from 1.56 s to 1.41 s in the sampled mobile reports. Drop-Set Pin's mobile LCP improved from 1.88 s to 1.51 s. Home's first paint improved from 1.53 s to 1.39–1.44 s, while LCP varied between 2.11 s and 3.03 s after the changes, versus 1.88 s in the baseline. These are Lighthouse lab samples. Home and Account did not show a uniform score gain. The audits still report Google tag execution and some unused CSS and JavaScript. Both shared fonts returned `Cache-Control: public, max-age=31557600` on direct anonymous requests. The Shop mobile cache-lifetime opportunity fell from 124 KiB to 20 KiB in the sampled runs.

## Verified on staging

- Crawled 28 URLs including 26 HTML responses, all six products, three category archives, the homepage, Shop, account, cart, checkout and policy pages. The intentional invalid URL returned 404. The HTML check found no blocking external stylesheet or synchronous external script in the head. Site Health reported zero critical findings.
- The six products returned LiteSpeed hits on repeat requests. Cart and checkout returned `private, no-store`. An isolated guest session added one Liquid Chalk, reached checkout with a rendered form and nonce, and restored the cart to empty. No order was placed.
- Browser checks passed for the homepage film and Quick Look, Shop Quick Look, the Camping category link, Drop-Set Pin variation selection, keyboard slide navigation, and clearing the variation to restore the base gallery. PHP syntax and 93 local test assertions passed.
- The four staging policy pages returned `follow, noindex` and were absent from the page sitemap. The physical staging `robots.txt` still contains `Disallow: /`. Production's live file currently allows normal storefront crawling. Verify the production robots rules after publication, especially if the publishing workflow copies files at the web root.

## Rollback

Compare the installed source hashes with `evidence.json` before reverting, to preserve work landed after this deployment. Reverse `delivery.patch` on the matching two files, then purge the affected staging URLs through LiteSpeed. The patch relies on pre-existing static fonts and requires no database or server-setting rollback.
