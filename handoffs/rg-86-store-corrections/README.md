# RG-86 — staging store inspection corrections

Date: 30 November 2026 (India). Tracking issue: https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/86

**Complete on staging: all 18 requested corrections are implemented and verified on https://testarea.roungroun.com only. The owner saved the bright Rank Math organization logo, completing item 17. Production is untouched; staging review and later publication remain separate.** No WordPress plugins were installed or activated. Source edits were made through WordPress's native plugin editor and read back through the connector. Product Studio is now 1.3.5.

## Requested changes and outcome

| Item | Staging outcome |
| --- | --- |
| 1 | Pin written specification, Woo parent weight, explicit variation weight and Product schema use 70 g. |
| 2 | Band written tension and contents list now show 10–15, 20–25, 30–35, 35–40 and 40–45 lb. |
| 3 | Band 250 g is explicitly package weight. Combined band weight is 108 g. Product schema describes item weight; Woo shipping weight remains 250 g. |
| 4 | Chalk written instructions and both conflicting gallery images now say to allow a few seconds to dry. Contents image also replaced. |
| 5 | All six native public long descriptions are portable HTML generated from the editable Product Studio fields. Studio-enabled products regenerate this description on future product saves; Studio-disabled products retain authored native descriptions. No Flatsome dependency in the generated description. |
| 6 | Woo dimensions and Google-facing Product measurements follow written specifications, including explicit pin and stove variation overrides. Unknown dimensions are cleared/omitted rather than guessed. |
| 7 | Stove fuel wording restored from the old description: standard butane cans, preferably 250 g, with camping-stove-supporting lids. The old page did not name a connector standard; none was invented. Manual compatibility/safety check retained. |
| 8 | Whistle table includes length 5.5 cm, diameter 7 mm and lanyard length 36 cm after looping. Owner subsequently confirmed approximately 20 g: written table says 20 g (approximately) and Woo/Product schema use 0.02 kg. |
| 9 | Terms no longer ask customers to update saved card numbers/expiry. Card number, CVV and expiry handling is described as Razorpay's responsibility. |
| 10 | Terms now describe HTTPS-protected transmission and remove the unencrypted-transfer clause. This wording concerns transmission, not an unsupported claim about all database storage. |
| 11 | Privacy, Terms and Returns support email/mailto now match Contact: help@roungroun.com. Existing +91 9125465999 matches Contact. Repeated details retained as requested. Contact page unchanged. |
| 12 | Shop information strip now links to the product collection instead of About. |
| 13 | Explore all products and the All products chip clear category/price filters and lead to the full Shop collection. |
| 14 | Stove removed from Uncategorized, retained in Camping. Future Woo saves and direct product-category assignments remove only redundant Uncategorized when another category exists. A sole Uncategorized assignment is retained. |
| 15 | Removed duplicate Returns title above the existing main heading. Policy/journey retained. |
| 16 | Cancellation assistance now concerns cancellation, dispatch and shipped orders. Return-page assistance unchanged. |
| 17 | **Verified:** Owner saved approved bright attachment 1656 through staging admin. Rank Math Organization.logo now matches the bright browser/Apple icon family. Public homepage and all six product schemas serve the new PNG. A before/after settings comparison shows only knowledgegraph_logo changed. |
| 18 | Shop remains once in the product archive sitemap. Only its duplicate page entry is filtered out; other pages/products remain included. Rank Math sitemap cache cleared and public XML verified. |

## Exact source scope

- `work/plugins/roun-groun-product-studio/includes/config.php`: portable descriptions, category cleanup, written-measurement parser, scoped Product JSON-LD correction. No recursive product save, price/stock mutation, or changes to offers.
- `work/plugins/roun-groun-product-studio/includes/admin.php`: two labels/help strings explain generated descriptions.
- `work/plugins/roun-groun-product-studio/roun-groun-product-studio.php`: version 1.3.5.
- `work/plugins/roun-groun-interface-studio/includes/shop-gallery.php`: three collection destinations and duplicate Shop sitemap filter.
- `work/plugins/roun-groun-request-centre/templates/centre.php`: cancellation-only assistance text.

Backups of these five files are under `before/plugins/`. Header, checkout, payment, authentication, order, refund logic, theme files, and CSS/JS were not edited. Old chalk media attachments were retained for rollback.

`data-changes.json` records exact before/after native descriptions, Product Studio configuration, dimensions, weight, categories and media references for the six products, plus edited page content. It is an audit/rollback record, not a script to replay blindly over later edits. Product IDs: 77, 938, 1044, 1063, 1099, 1197. Page IDs: 10 Returns, 212 Terms, 509 Privacy. Explicit variation corrections: pin 78 → 0.07 kg, 15.5 × 5 × unknown cm; stove 1199/1200/1201 length → 25 cm. Other variation fields were preserved.

## Verification and limits

- PHP 8.2.35 parsed all five edited PHP files. WordPress native editor accepted each change; connector readback verified deployed source.
- 22 isolated regression checks passed: description generation and future edits, idempotence, disabled-product preservation, category guards, unit conversion, package/item distinction, omission of unknown weight when no value is supplied, untouched offers, and sitemap scope. Fixture stubs are not a full WordPress test environment.
- 49 public HTTP/data checks: **49 passed; no failures**. All 21 requested URLs returned HTTP 200. All six Store API descriptions are clean HTML; product measurements match written data; Shop occurs once across page/product XML sitemaps; staging `Disallow: /` remains in force.
- Real browser: filtered Shop initially showed two products; Explore all products restored all six. Read back band specification/contents, cancellation assistance, single Returns title and correct support email.
- Fresh native product reads confirm name, slug, publication status, price, regular/sale price, stock quantity/status, attributes, variation IDs and short description unchanged for all six products. All three page-content writes match intended replacements exactly.
- No checkout, payment, order, refund or survey was submitted. No new end-to-end purchase test or three-device layout certification is claimed; no layout code changed.

## Completed logo verification

The owner selected existing bright 512 px PNG attachment **1656** and saved through the native staging admin. Readback confirmed the saved attachment/URL, public Organization.logo uses it on the homepage and all six product pages, and browser/Apple icons use the same bright master family. The settings comparison shows no unrelated SEO settings changed. See `logo-setting-verification.json` for the exact before/after setting and public homepage/icon observations. Earlier dedicated connector errors were resolved by the owner's manual save; no browser-policy workaround, wholesale settings replacement or Local SEO module activation was used.

Google's live search display cannot change until the approved correction is published to production and Google recrawls it; no timing/display guarantee is made. Production publication remains a separate user decision after staging review.

## Rollback and resumption

Before resuming, inspect issue 86, other agents' open work, current file contents and current product/page revisions. Merge small changes into current files; do not overwrite another agent's later work with these snapshots. For rollback restore only the affected source hunks/fields from `before/` and `data-changes.json`, including old gallery IDs/config media ID, then clear Rank Math sitemap cache. Old media remain available. To restore the original native descriptions, remove/disable the new generation hook first, otherwise a subsequent Studio-enabled save regenerates them. Keep all unrelated prices, stock, options and customer/order data intact.

## Reproducing local checks

From the project root, install local tooling under `store-corrections/runtime`: `npm install --prefix store-corrections/runtime @php-wasm/universal @php-wasm/node-8-2`. Run `node store-corrections/check.mjs`. This tooling is local only, not a WordPress plugin. `python store-corrections/verify.py` performs bounded read-only staging HTTP checks; it reads product permalink backups and uses `page_parser.py`. Results are in `test-results.txt` and `public-verification.json`.
