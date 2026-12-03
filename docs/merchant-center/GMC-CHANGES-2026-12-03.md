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

## Checkpoint 3 — submitted updates and verified intermediate results

Change01: existing supplemental file uploaded successfully through its existing native Update action. Pink/Red processed description already shows all five resistance ranges and package250g / net108g. Still recheck final 16/16 upload timestamp, all family readbacks and approval after processing. No new primary/source IDs.

Change02: native Undo dialog does not expose multipack. On Pink/Red, clearing Multipack textbox and unchecking Is bundle then Save produced a Product updated confirmation; processed is_bundleFalse verified, but multipack5 remains. Therefore blank editor value is not an effective removal; do not report multipack fixed. No wholesale Undo used; original image edits preserved. Corrected description survived save and is still source-driven.

Change03: existing return-policy URL saved as https://roungroun.com/refund-returns/ after live-browser verification of current public policy. Retained7days/India/free/new-only/method/exchange terms. UI field says only Days for refunds, no business/calendar selector; left blank pending owner's actual calendar-day commitment rather than inventing faster refund timing. Final persisted readback/review status pending.

## Planned change04 — narrow processed multipack rule for band family

Evidence: both offers are a packaged set of five DIFFERENT resistance levels, not five identical packs. Existing text-box clearing failed to remove upstream multipack5. ACTION: add primary Attribute rule for multipack, default-source behavior retained, modification Clear ONLY IF item_group_id equals1099. This scopes to the existing band family and does not affect unrelated/future product groups. Test preview and Google rule test before Apply; require unchanged approvals/no new issues. Do not modify existing title/description/default rules. RESULT: not applied yet.

## Checkpoint 4 — durable progress / production login needed

Enrichment update confirmed 3Dec2026 21:19IST: 16 updated /16 matched, all attribute names recognized, no file issues. Processed stove MatteWhite, band Beige/Black and whistle descriptions read back corrected and Approved. Both band bundle flags nowFalse through supplemental source. Pink/Red save was transient Processing; final inventory check remains. File validation: well-formed XML,16unique existing IDs, allowed supplemental fields only, no price/stock/image/identifier overrides, structured AI disclosure preserved.

Change04 NOT applied: native multipack rule editor disables operators and says only Google Support can configure this attribute. Cancelled/discarded the attempted rule; no draft saved and existing3rules preserved. Underlying Woo multipack5 must be removed at the owning source. Native blank textbox did not remove it; do not retry without a supported route.

Owner reply: processing takes1day; Roun Groun arranges courier pickup and customer does not print a return label. This contradicts existing download/print label setting and older website2–3business-day wording. Need synchronize actual policy wording and supported GMC representation; do not call label corrected yet. Investigate native available label options before changing it to an inaccurate customer-responsibility setting.

## Planned change05 — production source metadata and resynchronization

AUTHORIZATION: latest owner request covers factual GMC corrections, and owner offers admin access to any needed site. No new plugin/source package planned. Exact scope: existing Google for WooCommerce product/variant Google metadata (shipping measurement mappings, bundle/multipack fields), existing Product Feed refresh/sync and corresponding published return-policy wording if required by owner-confirmed one-day processing/courier pickup. Inspect current production admin and existing plugin mechanisms, take narrow before-values/backup; do not change pricing, inventory, orders, gateways, layouts, existing checkout bridge, IDs, tracking or connection permissions. Current public Woo variation DOM confirms eight pins70g/15.5×5cm, stove25×8.3×11cm, bands31.5×5cm/250g packaged; whistlepublic20g/5.5cm×0.7cm, chalk11.5×5×3.5cm/80g, tote30×7×23.5cm/500g. GMC raw source differs, so source-specific override/mapping investigation required rather than a fake product-measurement fix in Google. No source changes yet. Production admin login required; staging connector must not be used as though it were production.

Other reviewed areas: product reviews not enrolled; optional add-ons onlyAdvanced data source management active. No optional service enrollment undertaken. Analytics summary reviewed; low product traffic is a visibility/performance issue, not disapproval. Historical product titles in reports are not proof current titles reverted. Business/website verified and claimed; Free listings enabled; Google Ads and Woo links intact; no GA purchase source. Marketing Brand tab unavailable in this account, logo management not changed. Paused Ads unchanged.

## Checkpoint 5 — production access verified / exact source edit

Owner completed native production admin sign-in. Dashboard confirms correct production host and admin role. Current product body already clean/RG86 values; Google for WooCommerce3.10.1 active and no global Attribute Mapping rules. Native band variant forms directly show both1100/1101 gla_variation_attributes multipack5, isBundleyes. Woo weight0.25kg packaged unchanged; dimensions inherit parent31.5×5cm. Therefore exact source mutation under planned05: set only both variants' Google multipack to blank (omit), isBundle=no via native variation form Save changes. Native SKU/price/stock/weight/dimensions/content/cats preserved. Before-values5/yes; rollback5/yes. Then supported Product Feed sync to refresh stale outgoing values across six families. No PHP or package updates, API credential changes or blanket source resets.

Native variation rows initially loaded slowly; after one reload they appeared. No account/bot denial or persistent broken editor established; do not treat this as a storefront defect.

## Checkpoint 6 — source corrections verified and Merchant API successful

Production native variation Save changes persisted exactly4differences:1100/1101 multipack5→blank and isBundleyes→no. Fresh reload compared SKU, regular/saleprice, stock, shippingweight and all Google fields: no other differences. Google Beige/Black processed attributes now omit multipack and show is_bundleFalse; original price699/stock retained. This is a durable primary-source correction. Existing supplementalFalse can remain harmlessly until future maintenance; do not remove it until source readback verified for both.

Submitted supported Product Feed Sync-and-show refresh for6families without unpublishing. Production native Google-for-WooCommerce log3Dec2026 confirms current Merchant API batches:16:06:23UTC bands2/2success;16:07:57–16:08:01UTC pins8/8,chalk1/1,stoves3/3,tote1/1,whistle1/1success;0failures. Thus all16current offers submitted successfully including out-of-stock offers. Existing8orphanvariation diagnostics remain historical; no product deletion. No plugin upgrade/code edit needed. Google processed measurement readback remains pending; earlier pin screen was cached6days old before refresh processing. Never equate API success to final Google product processing/approval.

Whistle native issue initially said description blank. Current product body2670characters and excerpt nonempty. Re-saved unchanged native product to requeue; exact body/excerpt parity verified. Native logs confirm whistle productInputs.insert success. Recheck cached issue/status after connector status refresh before declaring resolved. No fabricated replacement description.

Return-policy URL persisted with7days/free/India and Verified status. GMC native label options inspected: Included in package / Download and print / Customer's responsibility; no courier-pickup/no-label option. Do not select inaccurate customer-responsibility or included-label option. Owner confirms courierpickup/no print. Public policy should explicitly explain pickup; GMC label representation remains limitation needing supported route/help rather than false data.

Owner's one-day statement may refer to processing rather than money reaching bank. Asked precise clarification asynchronously because Google field describes time until customer receives refund, while public policy says2–3businessdays. No timing changes submitted yet.

Browser connection interrupted after these verified changes. No pending product edits; source Save and refresh completed. Current task remains IN PROGRESS; continue policy, checkout/measurement checks, refreshed Google data/approval and final report. Keep raw logs/private IDs out of Git.

## Checkpoint 7 — processed measurement verification / policy wording plan

Fresh processed GMC readback for all16 primary offers: every offer Approved and Needs attention(0). All8pin variants nowshipping_weight70g; whistle20g/5.5×0.7×0.7cm; chalk80g/11.5×5×3.5cm; tote500g/30×7×23.5cm; all3stoves1400g/25×8.3×11cm; bands250g packageweight. Bothbandvariants omitmultipack and showis_bundleFalse. Old stale height/length overrides disappeared for pin/bands where Woo has no complete three-dimensional shipping package; do not invent missing height. This verifies Google processed the refreshed primary source, not merely that API accepted it. Preserve prices and intentional out-of-stock states.

Planned change06 BEFORE save: production WP page10 Refund and Returns Policy, native Gutenberg code editor. Current35054-character Custom HTML source; latest prior revision1687 (24revisions). In FAQ06 paragraph only, insert after existing sentence "ROUN GROUN will cover the return's entire shipping costs across the territory of INDIA.": "We arrange a courier pickup for approved returns in India. You do not need to print a return label." Reason: owner explicitly confirmed courierpickup/no-label printing; current policy only explains cost. Preserve complete policy styling, scripts, eligibility, contact details, dates, slug and existing refund-credit timing while clarification pending. Exact rollback: remove these two added sentences via native editor, or restore prior revision1687. No timing promise or false GMC label option will be submitted.

## Checkpoint 8 — connector clear / pickup published / two stale manual overrides

Native production Google Product Feed now6Active,0Pending/Disapproved/NotSynced and "No issues to resolve". Whistle Sync-and-show Approved. Its previous blank-description error cleared after unchanged product re-save and successful sync; no replacement text/code needed.

Change06 completed: native Save returned Page updated; fresh editor reload matches exact expected35154characters (100-character insertion only). Live public #rgj-cost confirms courier pickup/no printed label. Existing refund timing/eligibility/layout unchanged. New revision1690; prior1687 available for rollback.

Planned change07 BEFORE confirm: gla_1201 MatteWhite stove's native Undo edits dialog identifies active Product type="Camping and outdoor essentials", plus Identifier exists and Product image. Clear ONLY Product type override to let current supplemental taxonomy "Sporting Goods > Outdoor Recreation > Camping & Hiking > Camping Stoves" apply consistently with other2stovevariants. Preserve identifier/image edits. Native Undo is reversible by restoring exact prior manual type. Reason: obsolete manual value overrides maintained feed categorization.

Planned change08 BEFORE confirm: gla_1063 tote native Undo edits dialog lists Identifier exists and Maximum handling time. Processed maximumhandlingtime=1 is old manual override; current published handling1–2businessdays and existing Woo-generated shipping service total3–5days should own the delivery estimate. Clear ONLY Maximum handling time override; inherit existing shipping/source rather than imposing one-day maximum. Preserve Identifier exists and all pricing/stock/content. Rollback: manually restore max_handling_time1 only. No adjustment to real shipping charges or delivery promises.

## Checkpoint 9 — manual overrides corrected / checkout opt-in plan

Changes07/08 completed using native Undo edits with explicit single-attribute checkbox selection. Fresh stove processedtype nowmatches otherstoves: Sporting Goods > Outdoor Recreation > Camping & Hiking > Camping Stoves;1400g/25×8.3×11cm retained. Toteprocessed max_handling_time no longer present,500g/30×7×23.5cm retained. Other identifier/image edits preserved; no wholesale undo.

Planned change09 BEFORE save: Business info > Checkout currently selects "Don't include a URL". Fresh primary rawgla_78 contains exact-variant checkout_link_template https://roungroun.com/?rg_checkout_offer=gla_78&quantity=1. ExistingRG59 bridge links must stay product-specific; no account URLtemplate should override them. OfficialGoogle checkout_link_template documentation https://support.google.com/merchants/answer/13580733 explicitly requires select IncludeURL but leave textbox blank when URLs provided throughproductfeed, thenenable destination(s). ACTION: inspect expandednativeIncludeoption, preserveblankaccountURL and enableavailable existing Shopping destinationswithoutAdscampaignactivation; Save onlysupportedfeatureopt-in, notbilling/access/terms. Thenreadbackandverify existing in-stock linkreachescheckoutwithonecorrectselectedvariant. Inspectcartbeforetest andremoveonlytestadditionafter; nopurchase/contactdetails/payment. Rollback: restoreDon'tincludeURL; do notremoveproductfeedlinks. This addresses account-levelcheckoutoptout, not Ads budget or purchase tracking.
