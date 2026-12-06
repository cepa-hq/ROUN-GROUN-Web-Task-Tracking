# RG-104 · Homepage render-blocking requests

Implemented on staging 6 December 2026. Agent codex-home-css. Owner requested fixing the approximately one-second PageSpeed render-blocking estimate. The existing Home Studio file `includes/home-performance.php` is the sole changed site source file. RG102 is the prerequisite, and this patch applies to its deployed version. This coordination repository records the site change and does not deploy it automatically.

## Final implementation

The homepage emits five initial stylesheets directly in the document at their original positions. These are Home, Home Integration, Header, Shell and UI Vectors. Nine supporting sheets download as preloads and become stylesheets at the beginning of the footer, before existing interaction scripts. The two account sheets retain RG102's existing loading behavior. The original links remain in noscript fallbacks.

The code preserves original CSS rules, ordering and media conditions. Relative font and background URLs resolve against their original stylesheet URLs. Local file, extension, import and byte-limit checks retain normal links for unsupported cases. The changes run only on the front page and respect the existing performance-enable filter. Existing shop, account and checkout rendering paths continue through their existing hooks.

Only `RGH_Home_Initial_Styles` and its registration were added. Reverse `home-performance.patch` after inspecting later changes to remove this task. Current deployed file SHA-256 is `a06c0fb4695827ac9b1b79461451e2c2fa3a2f058692c78df7cfe986af3a0e14`. Before SHA-256 is `f6f60c89b18ae5e48796450cb584af9c86e519e321b480ed6cc9540dfd02fad6`.

## Measured results

Google hosted Lighthouse 13.6.0 baseline mobile estimated **1,060 ms** of render-blocking savings. The final report has no render-blocking warning on mobile or desktop.

| Hosted mobile metric | Before | Final |
| --- | ---: | ---: |
| First Contentful Paint | 1.503 s | 1.385 s |
| Largest Contentful Paint | 2.103 s | 1.952 s |
| Total Blocking Time | 105 ms | 380 ms |
| Performance | 96 | 89 |
| Layout shift | 0 | 0 |

Final desktop scored **97**, FCP 337 ms, LCP 814 ms, TBT 126 ms, CLS 0. A pre-change hosted desktop result was not captured, so there is no matched hosted desktop score comparison.

[Baseline mobile report](https://pagespeed.web.dev/analysis/https-testarea-roungroun-com/m2gi5rsyc7d6sf6nu3wa0b?form_factor=mobile)

[Final mobile report](https://pagespeed.web.dev/analysis/https-testarea-roungroun-com/nycnno878q5n7f2m014ym3?form_factor=mobile)

[Final desktop report](https://pagespeed.web.dev/analysis/https-testarea-roungroun-com/nycnno878q5n7f2m014ym3?form_factor=desktop)

A separate matched local Lighthouse 12.8.2 pass measured mobile FCP **2.0 → 1.5 s**, LCP **2.4 → 1.8 s**, TBT **530 → 790 ms** and performance **73 → 71**. Desktop measured FCP **0.8 → 0.5 s**, LCP **0.9 → 0.6 s** and performance **89 → 91**. It recorded no remaining render-blocking requests on either device. Each before/after pair is one lab sample and has execution/network variability. Render-time gains do not establish an overall mobile score gain. Tracking scripts remain active.

## Tradeoff

The final HTML compressed locally with gzip grew from **44,770 to 75,189 bytes**. Initial styles are now transferred within each homepage response, so they lose separate browser-cache reuse. Supporting styles retain their URLs and caching. Browser rendering waits on fewer requests. Full stylesheet inlining was measured and refined because it grew compressed HTML to roughly 113 KB and produced inconsistent mobile results. The task eliminates the warning and improves first paint in both final measurements, while overall mobile performance remains affected by script processing. Further reductions need a separate decision about critical-CSS extraction or tracking execution.

## Verification

- PHP 8.2.35 token parsing passed. Native WordPress editor saved successfully, independent server readback exactly matched the candidate.
- Public HTML text, link destinations and button labels match the baseline.
- All 14 styles retain their positions and the Woo mobile media condition. Inlined CSS has no unresolved relative URLs.
- Browser stylesheet inventory includes all supporting sheets after activation. Both fonts returned HTTP 200, and the lab trace recorded no failed HTTP resource requests.
- Mobile full-page dimensions remain 412 × 6912. Desktop remains 1350 × 5437. Final mobile CLS is 0.
- Browser checks covered Quick Look after the refined version, product search/cart/film controls during the task, and catalogue reset to six products. Font family and loaded product images match expected output.
- Patch round-trip reconstructed the exact final file. No plugins installed.

Staging implementation is complete for review. Production publication awaits the owner. Retain RG102 assets and cache rules when carrying this change forward.
