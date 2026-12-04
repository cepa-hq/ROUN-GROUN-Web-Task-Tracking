# Required publication checks — RG-100

Applies to every later Roun Groun design publication. Owner requested durable staging parity on4December2026. Current source baseline and exact policy replacements are in this directory; RG98/PR99 contains the complete Google account audit.

## Choose the release scope

1. Use a fresh live backup and a named release plan. Publish the intended plugin files/design settings and selected page content only. Do not use an old full-database import as the default design deployment.
2. Preserve current live orders/order items, customers/accounts, payments/refunds/refund destinations, reviews, survey submissions/rewards, coupons/usage, subscriptions if present, stock and operational queues. Their data can change after this checkpoint.
3. Preserve production Google/WordPress.com/Jetpack/OAuth connections and tokens, GMC/Ads IDs, Analytics/GTM tag configuration, Google verification, payment/Shiprocket settings, webhooks and native scheduled jobs. Never export secrets into Git. Do not disconnect/reconnect merely because a design changes.
4. Product content imports must retain current live prices/stock/SKUs/variations and Google IDs. Carry the corrected four Google band fields; preserve live Google sync status, errors, timestamps and processed caches rather than importing stale staging badges.

## Protected source and content

- Policies: use current approved one-day RETURN PROCESSING and bank/provider-dependent REFUND ARRIVAL wording; merchant courier pickup/no printing; current Razorpay credential explanation and Google Analytics/Merchant/Ads measurement disclosure. Keep seven-day eligibility and all unaffected clauses. Read every policy before any future wording change; follow ../../policies/STANDING-INSTRUCTIONS.md.
- Product Studio includes/config.php: portable native descriptions, named-category cleanup and written-spec Product measurement filter. Preserve six factual product configurations and clean source descriptions; package250g and net108g are distinct.
- Checkout Studio includes/cart.php: RGCK_Merchant_Entry and its wp_loaded19/Google adapter hooks. Preserve newer email/checkout designs around this source. Do not replace the current whole plugin with an older package just to restore a bridge.
- Core Header includes/shell.php: single-head-title compatibility repair.
- Interface Studio includes/shop-gallery.php: remove only duplicate page Shop sitemap entry; keep product archive Shop entry.
- Keep the brighter approved Organization/logo/icon assets, canonical URLs, utility/archive noindex decisions, category/brand mappings, sitemap exclusions and product schema. A matching displayed plugin version alone does not prove matching source.

## Environment settings

- Production home/site/canonical/schema/feed/checkout URLs must resolve to https://roungroun.com. Staging equivalents remain https://testarea.roungroun.com.
- Physical staging robots.txt is User-agent:* / Disallow:/. NEVER deploy that file to production. Production robots must allow intended public crawling and declare the production sitemap while protecting private routes.
- Do not migrate Rank Math sitemap caches/transients or Google claimed-site URL-match caches between environments. Refresh native caches after URL mapping; verify generated XML has the correct host and Shop appears once.
- Existing Google source URL-match protection must not be bypassed to make staging sync to production Merchant Center. Account links remain external and already completed. Staging shares existing analytics destinations by prior owner choice; do not silently change that choice.
- Supplemental enrichment in Google is account-side; preserve the current16row source and rules from RG98. Never upload stale staging data to replace it.

## Concrete release verification

Run python3 verify-public.py from this directory while both sites are available. The script makes public GET requests only and exits1 for failed assertions. Check all failures; current recorded exception is production cached duplicate Shop, pending separate approval for its unchanged-settings cache refresh. Do not silently waive new differences.

The comparison covers policy wording, page/product SEO, canonicals/robots, written-spec Product weights, sitemap destinations and staging-vs-production crawl protection. Also verify native account connection status and the four owning band fields, current prices/stock, and a safe checkout smoke test for the actual changed code. A successful link-status check does not prove a real purchase conversion.

After publication verify no testarea hostname in production HTML/schema/sitemap/checkout feed, one head title, retained verification/logo/icons, unchanged policies, intended private-route noindex, working Merchant bridge and existing Google links. Record changed files/settings, reason, tests, any failures and rollback checkpoint in ChatGPT and GitHub. Keep rollback selective.

This checklist is a required release process and read-only regression check, not an automatic blocker inside Hostinger/All-in-One WP Migration and not permission to publish now.
