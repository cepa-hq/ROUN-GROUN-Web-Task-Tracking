# GMC changes and reasons — 3 December 2026

Task: RG-98. Agent: codex-gmc-health. Scope: production Merchant Center audit and verified factual corrections. No paid campaign activation, spending, security/access changes or unsupported claims authorized.

## Checkpoint 1 — audit opened, no account changes yet

Read coordination instructions and RG-57/RG-59 handoffs. Existing Merchant API integration, 16-offer supplemental enrichment and exact-variant checkout bridge must be preserved. Current overview: all 17 products approved; no limited, disapproved or under-review products. This is an approval snapshot, not proof that all fields are accurate. Ads are paused; this is not corrected without budget authorization. Initial recommendations include optional shipping, customer reviews and PayPal enrollment; recommendations are not automatically defects.

## Change record convention

Each numbered change records BEFORE state, evidence/reason, exact surface and planned action BEFORE saving. Follow with actual result/readback and remaining processing. No private account identifiers, customer data, billing information, raw private analytics or credentials belong here.

## Inspection checklist

- [ ] Product inventory, diagnostics and factual attributes
- [ ] Notifications and account-policy issues
- [ ] Primary/supplemental source health, rules and refresh
- [ ] Shipping and returns versus published terms
- [ ] Business identity, website claim, branding and checkout
- [ ] Free-listing eligibility and store quality
- [ ] Other settings, links and optional recommendations
- [ ] Final verification and owner handoff

## Checkpoint 2 — detailed read-only findings

Inspected all 17 offer detail pages: 8 pin variants, 3 stove colours, 2 band colours, chalk, tote, whistle and one Google-discovered parent pin. All 17 approved; Needs attention and account setup/policy pages report no issues. Free listings enabled for India, country setup complete. Website verified/claimed. Native primary source has 16 offers; 16/16 supplemental matches, all attributes recognized, no file issues. Presence-guarded structured title/description rules intact. Automatic price and availability updates enabled. India timezone correct. Ads remain paused. Store quality Good, shipping/return costs and images Exceptional, return window Great. Do not alter real delivery/return promises to improve a score.

Live storefront now contains the owner-approved RG86 specifications, whereas raw primary GMC data still contains old Flatsome descriptions and old shipping measurements. This is source staleness/mapping, not a reason to replace stable product IDs. Feed fields must be corrected without changing price/stock or checkout logic. Four out-of-stock offers are intentional and must stay out of stock.

## Planned change 01 — refresh existing supplemental factual descriptions

BEFORE: band descriptions say exact resistance unspecified and call 250 g set weight; stove fuel compatibility deferred entirely to manual; whistle dimensions/weight absent. SOURCE/EVIDENCE: current live specifications and explicit owner values: band levels 10–15, 20–25, 30–35, 35–40, 40–45 lb; package 250 g / combined bands 108 g; whistle 5.5 cm × 7 mm, looped lanyard 36 cm, approx20 g; stove preferred250 g butane can with camping-stove-supporting lid, connection must match manual. Chalk allow a few seconds to dry. ACTION: replace only corresponding structured_description content in existing 16-row roun-groun-merchant-enrichment.xml. Preserve IDs, titles, categories, groups, price/availability ownership and all unrelated attributes. Git stores before/after source. RESULT: not applied yet.

## Planned change 02 — remove false band multipack classification

BEFORE: both band variants have processed multipack5 and is_bundleTrue; raw source supplies is bundletrue, no multipack value. A packaged set contains five different resistance levels, not five identical retail packs or a retailer-added main-item/accessory bundle. Google specifications: https://support.google.com/merchants/answer/6324488 and https://support.google.com/merchants/answer/6324449. ACTION: inspect native edit fields, remove only multipack override on both offers; submit is_bundlefalse in existing supplemental source to override false owning feed flag, preserving all other manual edits. Underlying Woo bundle flag should later be corrected at source. RESULT: not applied yet.

## Planned change 03 — return-policy canonical URL

BEFORE: verified policy points to /refund_returns/, redirecting to /refund-returns/. ACTION: update existing policy URL to final current public URL only; retain existing7days/free/India terms. Refund processing time is blank; inspect unit semantics before adding, since website promises2–3 BUSINESS days and GMC may use calendar days. Do not silently turn a business-day promise into a faster calendar-day promise. RESULT: not applied yet.

## Remaining investigation

- Pin feed shipping weights100/450g versus current Woo/native variation70g; stale raw source measurements across families. Need existing production Google-for-Woo attribute mapping and resync, no new plugin.
- GMC has no purchase/key-event source; only existing Ads and Woo links. Linking analytics can expand access; inspect exact property and requested permissions before any connection.
- Checkout account UI still says opted out despite feed-level exact-variant links; preserve bridge, investigate native supported setting.
- Brand management is not exposed in Marketing navigation in this account; cannot claim logo changed.
- Return-label delivery method and business address precision cannot be independently confirmed; do not invent warehouse facts.
