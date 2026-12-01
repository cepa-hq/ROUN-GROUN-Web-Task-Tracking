# RG-88 — Roun Groun 404 redesign

1 December 2026 (India). Staging only: https://testarea.roungroun.com/404/
Tracking: https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/88
Branch: `agent/codex-404-redesign/rg-88`. Base: `ff256000f810d06e2db68bfae0105044153c7606`.

## What changed and why

The supplied URL is a genuine missing URL, rendered by the native host in the existing Core Header plugin. Its old body had only a heading, paragraph and Browse products link; there was no useful search in that body. The native host had already replaced Flatsome, so editing a Flatsome template would not fix the displayed page.

Only `wp-content/plugins/roun-groun-core-header/templates/site-shell.php`, inside `is_404()`, changed. A scoped responsive recovery panel now uses warm paper, brand wine, teal/gold details and a restrained floating compass inside the 404 artwork. It inherits the existing website font. There are no new images, remote fonts, JavaScript dependencies or installed plugins. Reduced-motion preferences disable the decoration animation and transitions.

The new labelled product search is a standard GET form to the site's existing search renderer: `/?s=QUERY&post_type=product&rghc_results=1`. This works without page-specific JavaScript. It has native empty-input validation, max length120, mobile Search keyboard hint and visible focus styles. The form uses its own class so the header popup's event handlers do not capture it. Three quick suggestions use the same route. Shop, Home and Contact links stay on the current site's origin and use WordPress-generated URLs.

Existing document helpers, HTTP404 status, SEO, header/footer, commerce routes, search engine/index/results UI, authentication and cart behavior were left intact. Inline CSS is emitted only on404 responses; no global stylesheet or asset-version edit was needed. Other PHP branch prefix/suffix are byte-preserved. No production write or theme/vendor/core edit.

## Files

- `before/site-shell.php`: fresh exact source backup before editing.
- `site-shell.php`: planned replacement, matching deployed readback exactly.
- `deployed.php`: connector readback after native editor saved successfully.
- `verify.py` / `verification.json`: bounded anonymous HTTP, route, status, SEO and source-scope checks.
- `check.mjs`: local PHP syntax parse using the existing local PHP-WASM tooling from RG86; tooling is not a site plugin.

Deployed SHA256: `dcd2cf07d7a14cd573c13823e580d8bf1013cc58e45560818f7ec9190f61fa3b` (15431 UTF-8 bytes).

## Verification

- PHP8.2.35 `token_get_all(..., TOKEN_PARSE)` accepted the full file before deployment. WordPress native Plugin File Editor also accepted it and reported File edited successfully. Fresh connector readback equals the planned source.
- Real browser: liquid chalk via Search button and campingstove via Enter each returned the correct single product; Resistancebands suggestion also returned the correct product. Empty search stayed on404 and focused the required input. A nonsense query rendered the existing zero-result recovery UI.
- Responsive reflow checked via ordinary browser zoom at CSS viewport widths1090,909,779,681,545,454,340, then1363 after resetting100% zoom. No horizontal overflow. At340, artwork stacks above text, navigation stacks vertically, input44px high and submit46px high remain contained and usable. Desktop and full-page narrow layout visually inspected.
- These were CSS reflow checks, not real-device or touch emulation. DevTools access was disabled by organization policy and was not bypassed; exact320/390/430/768/1280/1440 certification is not claimed.
- All42 anonymous HTTP and source checks passed: supplied404 and arbitrarymissingURL return404/noindex, product searches and Shop/Home/Contact return200,404styles are absent on non404routes, special-character query is escaped, form route/validation and single header/footer confirmed. Full result is recorded in `verification.json`.
- No order/payment, cart, refund, account or survey submitted; no plugin installed/activated. No production deployment.

## Resume / rollback

Inspect issue88 and current source before resuming or rolling back. Other agents may have later changes. To roll back, replace only the RG88 is_404 branch with the original branch in `before/site-shell.php`; do not blindly overwrite the complete file if other branches changed later. Header/footer, query handlers, options and all product/order data require no rollback because they were not edited. Preserve true404 status and existing staging indexing protection.

Owner can review the staging URL above. Publication remains a later user decision; this task does not merge or publish production.
