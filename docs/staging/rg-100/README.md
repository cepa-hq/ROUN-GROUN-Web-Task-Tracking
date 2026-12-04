# RG-100 — production fixes mirrored into staging

4 December 2026 (India). Owner authorized staging parity to prevent later design publication reverting GMC/SEO/policy corrections. Issue100; branch agent/codex-staging-parity/rg-100. Reference: RG98 / PR99, RG55, RG59, RG82, RG86.

## Actual staging changes

| Surface | Change | Reason |
|---|---|---|
| Returns page10 | Seven exact replacements: pickup/no-print statement plus six refund-processing/arrival corrections | Match the approved production wording; one-day return processing after receipt/inspection, bank/provider-dependent arrival |
| Privacy page509 | Five exact replacements incorporating the final Analytics/Merchant/Ads disclosure, ad-click identifiers, cookie measurement and Razorpay credential handling | Match authorized Google reporting and existing payment operation |
| Band variation1100 | Remove _wc_gla_multipack=5; _wc_gla_isBundle yes→no | A five-level manufacturer set is not five identical retail packs or a retailer-added bundle |
| Band variation1101 | Same two changes | Same source-data correction as production |
| Rank Math Sitemap | Native Save Changes without editing any options; regenerated stale cache | Staging cached XML named production URLs despite correct local configuration. Fresh XML now uses staging URLs and retains one Shop entry |

No WordPress plugin was installed, activated, replaced or upgraded. No PHP/JS/CSS/theme file was edited. Existing newer Checkout Studio1.3.8 email design retained.

## Cross-policy review and exact saved source

All four current staging policies read before writing. Returns/Privacy needed updates; Shipping/Terms needed none. Eligibility, seven-day return window, costs, exclusions, original-method routing, verified COD bank form, email notices and unrelated clauses retained. Outbound shipping1–2-business-day handling/2–3-day transit/3–5-day delivery and return/replacement courier transit2–4businessdays describe separate stages and were preserved.

Exact before/after replacements: policy-replacements.json. Full public source snapshots: before/ and after/. Fresh MCP reads exactly equal prepared source:
- Returns35063→35322characters.
- Privacy34503→34965characters.
- Shipping9478characters unchanged.
- Terms48050characters unchanged.
The staging policy source differs from the production report lengths by the expected nine-character testarea hostname prefix; public policy main text parity was verified after hostname normalization. Styles/scripts/SVGs, headings and IDs/anchors remain byte-identical within each changed page. Privacy only removes obsolete inline emphasis and adds one inline Google information link, as in production. Desktop native browser visuals show contained text and preserved spacing. No new mobile viewport test is claimed; responsive source is unchanged.

Rollback: guard the current source and reverse only the exact replacements or four owning metadata fields. Native revisions and Git before snapshots exist. Do not restore an old whole site/database or overwrite later design edits.

## Existing fixes verified and retained

- All six native product descriptions nonblank and clean HTML without old Flatsome shortcodes.
- Written measurements retained; pin70g, whistle approx20g/5.5cm/7mm/36cm lanyard; bands250g package versus108g combined bands with all five force ranges; stove original fuel wording and chalk few-seconds drying retained.
- Existing Product Studio portable-description/category-cleanup/written-measurement schema hooks present.
- Existing Merchant exact-variant checkout bridge remains in Checkout Studio includes/cart.php. Current bridge emits checkout URL from the current environment; no obsolete gla-incompatible add-to-cart template restored.
- Existing Core Header single-title repair present.
- Existing Interface Studio duplicate Shop sitemap filter present.
- Rank Math bright logo attachment1656 and matching site icon retained.
- Public metadata/schema check validates titles, descriptions, canonicals, robots, Product measurements and current production hostname hygiene across both environments.
- Both band variations fresh API readback confirms multipack absent and isBundleno. SKU/prices/stock/weights/dimensions/description/attributes/media preserved. Parent body/excerpt/Studio configuration unchanged. The native variation-save hooks also added empty _rgrv_brand and _rgrv_mpn placeholders on each variation; no review identifier/content was supplied. These harmless generated placeholders were left intact. Full other-metadata byte equality is therefore false, recorded explicitly in product-attribute-verification.json.

## Google connections and environment handling

The approved GA4↔Merchant and GA4→Ads links are account-level Google settings; they do not need separate copies for staging. Staging native Google Accounts already shows the existing Merchant/Ads connections; no reconnect/disconnect/claim/settings-save/manual Product Feed sync was performed. Private account IDs, emails, OAuth values and metrics are deliberately omitted from Git.

The existing Google plugin source checks the claimed-site URL against the current site URL before product pushing (MerchantCenterService::is_ready_for_syncing; ProductSyncer::validate_merchant_center_setup). No new guard was added or forced-true filter installed. A live successful staging product push was not tested or claimed.

Staging still uses the existing shared tag destinations previously requested by the owner; no tracking change or claim of isolated test analytics. Cached staging Google sync/error badges were not forged as Approved or copied over live status. Whistle source description is nonblank; its old staging cached error is not evidence of a current production issue.

Production-only Google settings remain in Google: existing supplemental16rowXML and data-source rules, canonical return-policy URL, processed overrides, account links and account-level return/shipping settings. Do not replace these external sources with a stale export. Production supplemental XML source remains authoritative in RG98 / PR99.

## Verification and remaining production follow-up

Executable read-only check: verify-public.py with manifest.json. Public GETs only; no login/configuration write/feed sync/indexing request/checkout/order/payment. Final observed result:216passed /1failed. Only failed assertion: production Shop appears once in sitemap. Staging sitemap/index URLs, single Shop entry and normalized destination set pass. All four policy main wording comparisons pass.

The production page sitemap still serves an older cached duplicate Shop entry. A proposed native unchanged-settings Save on production was rejected by automatic approval review because this request authorizes staging-first changes. No retry, bypass or production save occurred. Explicit owner permission was requested separately; do not mark this production follow-up complete until a successful save/readback is recorded.

The initial comparison also identified staging stale sitemap URLs; native staging Save fixed them. Initial Privacy mismatch was only the plain testarea hostname; correcting test normalization resolved it without another policy edit. All real test results are retained in public-verification.json; no clean-production claim.

Native staging Sitemap save displayed Settings updated. No fields were edited. A pre-save DOM capture used an incorrect name prefix and returned zero; no full45-field staging option equality is claimed. Visible200links-per-sitemap/excluded-posts/excluded-terms values stayed the same. Production save did not execute.

## Publication requirement

Read PUBLISH-CHECKLIST.md before the next release. Current parity and the executable check reduce regression risk; they do not turn an arbitrary whole-database restore into a safe publication. Preserve live business data and Google connection options, map environment URLs correctly, regenerate caches and never copy staging robots.txt onto production.

## Coordination/checkpoints

Read AGENTS/workflow, open issues/PRs through99 and all branches/recent main commits. Created issue100 and own branch before writes. Pre-save commit d8524f74117e5ed38732293a101217f3f4146bcb records all four public policy baselines and exact replacement intent. Rechecked overlap before saves. No other agent branch changed; no merge or production design publication performed. Issue/PR remain open for owner review.
