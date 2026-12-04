# GMC changes and reasons — 3 December 2026

Task: RG-98. Agent: codex-gmc-health. Scope: production Merchant Center audit and verified factual corrections. No paid campaign activation, spending, unrelated security/access changes or unsupported claims authorized. The owner explicitly approved the existing Analytics-to-Merchant and Analytics-to-Google-Ads data-sharing links on 4 December; their scopes and verification are recorded below.

## Current status — verified 4 December 2026 (India)

Audit and authorized factual fixes are implemented. The owner clarified one-day return processing and approved the existing Analytics/Merchant Center link; both policy wording and that link are now implemented. The approved direct Analytics/Ads link is also completed. The remaining Google interface limitations are listed below; this is not an all-issues-resolved claim. The checkpoint history below records plans before changes and subsequent results.

| Area | Actual change and reason | Verified result |
|---|---|---|
| Stale primary product feed | Used the existing WooCommerce Sync-and-show action for all six families; preserved the already-correct Woo shipping values and stable offer IDs | All 16 API offers received successfully with zero API failures; Google processed the corrected measurements |
| Band classification | Both variation IDs 1100/1101: Google multipack 5 → blank; isBundle yes → no, using the native variation form | Exactly four source metadata changes; both Google offers now omit multipack and show is_bundle False |
| Supplemental product descriptions | Updated the existing 16-row XML with exact resistance ranges, 250 g package versus 108 g net bands, whistle dimensions/approx. 20 g, stove fuel wording and chalk drying wording | 16 matched, all attributes recognized, no source issues; structured AI disclosure retained |
| Returns policy link | Replaced the redirected underscore URL with https://roungroun.com/refund-returns/ | Existing Google policy remains Verified, 7 days, free returns for India |
| Courier pickup wording | Added exactly two sentences to production WP page 10, FAQ 06: courier pickup is arranged and no printed label is needed | Page updated; fresh editor source matched expected insertion; live paragraph verified |
| Return processing versus bank credit | Updated Returns summary and FAQ 04/05 after the owner's clarification | One-day processing after receipt remains subject to eligibility; bank/provider-dependent receipt replaces fixed credit promises |
| Privacy and Google reporting | Updated existing collection/use/cookie copy to explain Razorpay card handling and Analytics/Merchant measurement | Exact prepared source saved; public wording and desktop layout verified |
| Stove category override | Removed only the obsolete manual Product type override on Matte White gla_1201 | All three stove variants use the maintained Camping Stoves taxonomy |
| Tote handling override | Removed only the manual maximum-handling-time=1 override on gla_1063 | Google inherits the existing shipping/source configuration; obsolete override absent |
| Whistle connector validation | Re-saved the existing, nonempty product description unchanged and refreshed through the existing connector | Old blank-description error cleared; Approved, no connector issues |

### Final health and durability checks

- 4 December: Merchant Center overview shows 17 Approved, 0 Limited, 0 Not approved and 0 Under review. Inventory is 16 submitted API offers plus one Google-discovered parent pin listing; the parent listing is also Approved with Needs attention (0).
- Production Google for WooCommerce reports six Active families, zero Expiring/Pending/Disapproved/Not Synced, and "No issues to resolve". An overnight automatic synchronization is visible, so this is not only a manual refresh result.
- After that automatic synchronization, targeted fresh Google readbacks confirm both band fixes, pin shipping weight 70 g, whistle 20 g / 5.5 × 0.7 × 0.7 cm, tote 500 g / 30 × 7 × 23.5 cm with no one-day override, and the corrected stove category / 1,400 g / 25 × 8.3 × 11 cm.
- Earlier full processed readback covered all 16 API offers, including all eight 70 g pins, all three stoves, both bands, chalk 80 g / 11.5 × 5 × 3.5 cm, tote and whistle. Missing full three-dimensional packaging measurements for pins/bands were not invented.
- Primary raw pin description now contains clean specifications, not Flatsome shortcodes. Woo product prices, stock, SKUs, content, IDs, existing image and identifier overrides, and the checkout bridge were preserved.
- Public Contact page phone/email and displayed locality agree with Google business details. Website remains verified/claimed, free listings enabled, automatic price/availability updates enabled, existing structured-text rules retained. Store quality remains Good.

### Open items — do not mark these fixed

1. **Checkout opt-in interface:** selected Include URL, left the account URL blank as Google's product-level instructions require, retained Show in ads, and saved. After reloading and reopening, the interface again selected Don't include URL. Therefore persistence was NOT verified and opt-in is NOT reported as fixed. Native per-product checkout_link_template is present. A live test reached the clean /checkout/ URL with exactly one red 7.8 mm pin at the correct price; only the added test item was then removed and the cart was confirmed empty. No order/payment was submitted. Do not add a competing account-wide template: Google's instructions say not to use account and product-level URL methods together. Repeated blind save attempts are not warranted; this needs a supported Google resolution.
2. **Courier pickup label representation:** current native Google policy still says Download and print, Free. The editor offers only Download/print, Included in package, or Customer responsibility. None truthfully describes merchant-arranged pickup with no customer-printed label. No false replacement was selected. Website wording is corrected; Google label wording remains an explicit limitation requiring a supported option or Google support. No support message was sent.
3. **Refund receipt timing — clarified and public copy corrected:** owner confirms one day is return processing, not bank credit. Public Returns summary and FAQs now say one-day processing after receipt, subject to existing eligibility/inspection, with bank/provider-dependent receipt. The old fixed prepaid/COD bank-credit promises were removed. Google's optional days-until-receipt field stays blank because no fixed bank-credit maximum is committed.
4. **Purchase measurement — both approved links connected:** the existing roungroun.com Analytics property is linked to Merchant Center with an Active source, and directly to the existing Roun Groun Google Ads account with Completed (1) / Link created successfully. Final review used auto-tagging ON, Personalised Advertising OFF and extra Analytics editing access OFF. After reload, personalization remains Disabled and all five Ads-linked role groups are Viewer. Merchant connected services includes Analytics, Ads and WooCommerce. No new tag/property, imported conversion action or actual purchase test was created. Reporting population may take time; link completion is not a claim that new purchase data has already arrived.

5. **Ads:** campaigns/ad groups remain paused or removed. This explains the no-ads-running banner. No campaign was activated and no spending/budget/billing change was made.
6. **Branding:** Marketing does not expose the Brand management surface in this account. No Merchant Center logo change or Google display guarantee is claimed. No ownership/access changes were attempted to unlock it.

### Scope and handoff

No website PHP, JavaScript, CSS, theme or plugin package source was edited; no new plugin was installed. Production changes were native Google/Woo metadata/settings and the narrowly scoped policy paragraph authorized by the owner's GMC correction request and explicit pickup statement. Staging connector reads were diagnostic only; they were not used to write production. The Git repository is the coordination hub. Changed files are this log, the before/after enrichment XML files under docs/merchant-center/rg-98/, AGENTS.md, docs/policies/STANDING-INSTRUCTIONS.md and docs/policies/POLICY-CHANGES-2026-12-04.md. The additional owner-directed instruction/policy scope was declared before edits.

PR 99 remains open for review, with issue 98 open for the decisions/limitations above. No merge. Rollback details and exact before-values remain in the checkpoint history. No private logs, customer data, account identifiers, credentials or financial exports are included.

## Checkpoint 1 — audit opened, no account changes yet

Read coordination instructions and RG-57/RG-59 handoffs. Existing Merchant API integration, 16-offer supplemental enrichment and exact-variant checkout bridge must be preserved. Current overview: all 17 products approved; no limited, disapproved or under-review products. This is an approval snapshot, not proof that all fields are accurate. Ads are paused; this is not corrected without budget authorization. Initial recommendations include optional shipping, customer reviews and PayPal enrollment; recommendations are not automatically defects.

## Change record convention

Each numbered change records BEFORE state, evidence/reason, exact surface and planned action BEFORE saving. Follow with actual result/readback and remaining processing. No private account identifiers, customer data, billing information, raw private analytics or credentials belong here.

## Inspection checklist

- [x] Product inventory, diagnostics and factual attributes
- [x] Notifications and account-policy issues
- [x] Primary/supplemental source health, rules and refresh
- [x] Shipping and returns versus published terms
- [x] Business identity, website claim, branding and checkout
- [x] Free-listing eligibility and store quality
- [x] Other settings, links and optional recommendations
- [x] Final verification and owner handoff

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

Owner reply: processing takes1day; Roun Groun arranges courier pickup and customer does not print a return label. Courier pickup conflicts with the existing download/print label setting. One-day processing may refer to approval rather than refund receipt; timing needs clarification. Need synchronize actual policy wording and supported GMC representation; do not call label corrected yet. Investigate native available label options before changing it to an inaccurate customer-responsibility setting.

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

## Checkpoint 10 — resumed 4 December / final handoff

Restored the task from Git after the session pause, re-read coordination instructions, checked open issues through99 and confirmed main stillff256000f810d06e2db68bfae0105044153c7606. No new declared GMC overlap observed; no claim about unpushed work. Browser sessions preserved production and Merchant Center access. Fresh account status, overnight native connector synchronization and targeted processed readbacks confirm the fixes persisted. Google-discovered parent pin remains Approved with clean current description. Return policy current URL and unresolved download/print field read back without changes. No additional account mutation was needed in this resumed pass. The current-status section above is the authoritative outcome; earlier not-applied/pending entries describe historical checkpoints, not unresolved band/measurement fixes.

## Checkpoint 11 — owner answers / standing rules / implementation plan, 4 December

Owner explicitly clarifies that one day is RETURN PROCESSING, not money reaching the customer; bank working days and instant-payment support affect receipt. Owner explicitly approves linking the existing Analytics property to Merchant Center for purchase/conversion reports and asks for the existing ecosystem to work synchronously. No repeated permission request is needed for that specific link. A new binding agreement or materially different access would still need its own handling.

Standing instructions are recorded in docs/policies/STANDING-INSTRUCTIONS.md and referenced from AGENTS.md on this branch. Exact scope expansion was declared in issue98 comment7399870287 before edits. All four current production policy pages were read in full in the browser: Returns, Shipping, Terms and Privacy. Main staysff256000f810d06e2db68bfae0105044153c7606; open issues through99 show no new declared overlap.

Research: current canonical Razorpay Normal Refunds https://razorpay.com/docs/payments/refunds/normal and Instant Refunds https://razorpay.com/docs/payments/refunds/instant distinguish merchant/provider/bank stages and bank-dependent receipt; instant fallback is not a universal guarantee. Use current canonical docs, not older cached CDN summaries with different timings. Google https://support.google.com/merchants/answer/14166401 describes linking an existing Analytics purchase source; https://support.google.com/analytics/answer/6366371 prohibits PII in Analytics. No fixed provider/bank maximum is being invented for the public policy or Google's days-until-receipt field.

Planned change10 BEFORE saving live policy: production page10, Returns. Replace only the three overlapping refund timing blocks: at-a-glance card, FAQ04 refund processing, FAQ05 prepaid/COD receipt. Explain one-day return processing after receipt/inspection under unchanged eligibility; refund initiation/approval is distinct from bank credit. Preserve original-method routing, verified COD bank form, email notification, seven-day window, exclusions, costs, courier pickup text and all existing markup/assets/layout. Exact native HTML needles/diff will be captured before Save. Leave Google's refund-receipt Days blank because no fixed bank-credit maximum has been committed.

Planned change11 BEFORE saving live policy: production Privacy page509. Existing order-information use/sharing and aggregate-only language must not contradict the newly authorized Analytics/Merchant purchase-measurement link. Add a concise Google measurement disclosure within the existing information-use/cookie sections, covering purchase events, item/order reference/value, browser/cookie identifiers and connected Google reporting. Keep card credentials with Razorpay; do not add unverified user-level data sharing or a new tracking/consent implementation. Preserve unrelated rights/security/contact clauses. Exact before/after native HTML text will be recorded before Save.

Policy comparison: Shipping has outbound handling/transit times and damage-in-transit support, not a refund-credit promise; Terms refers to Returns and Privacy rather than restating timings. No semantic change to Shipping or Terms is planned unless exact editor/source readback reveals an affected contradiction. In particular, do not change outbound order handling1–2businessdays to one-day returns processing.

Planned change12 BEFORE linking: native Merchant Center General > Key event setup, existing roungroun.com Analytics property only. Preserve current auto-tagging and Ads/Woo connections. Read the final selected property/data-sharing settings, complete the owner-authorized link, reload and verify source/status. Inspect existing Analytics/Ads/site measurement links; do not create duplicate tags/events, activate ads or change budgets. Do not report real purchase delivery as tested without an actual authorized purchase; no purchase is planned.

## Checkpoint 12 — exact policy patches ready before Save

Native source captured: Returns35154characters (prior revision1690), Privacy34494characters (prior revision1686). All6Returns needles and5Privacy needles match once. PreparedReturns35313characters with full HTML tag sequence identical; preparedPrivacy34934characters with identical headings/section IDs/styles/scripts and existing component containers. Exact before/after wording and per-policy no-change reasons are recorded in docs/policies/POLICY-CHANGES-2026-12-04.md before saving. Privacy inline data-use link researched from officialGoogle page. Merchant link final review shows only existingproperty → currentMerchantCenter, conversion report access; owner has authorized this exact data sharing. No binding-agreement checkbox displayed. Link action remains pending until privacy copy is saved.

## Checkpoint 13 — policy saves and Analytics link verified

Change10 completed: Returns exact prepared35313-character source persisted after fresh native reload; Page updated, new revision1692 (prior1690). Live FAQ04/05 and at-a-glance wording show one-day return processing and bank/provider-dependent arrival. No old2–3business-day or2business-day credit promises remain in live Returns. Full HTML tag sequence, styles, scripts, SVGs, IDs and links unchanged. Seven-day eligibility, approval, COD form, original-method routing and pickup text retained.

Change11 completed: Privacy exact prepared34934-character source persisted after reload; Page updated, revision1691 (prior1686). Live sections01/02/06 show Razorpay card handling and the measurement/cookie disclosure; rights/contact/security clauses retained. Desktop visual inspection of changed Privacy and Returns cards shows text contained cleanly within existing components. No new mobile rendering test claimed; existing responsive styles are unchanged.

Change12 completed: native final link review matched existing Roun Groun Analytics property and Merchant Center. Clicked Link to Merchant Center once after owner approval and public disclosure save; success notification explicitly confirms linked. Supported Refresh conversion sources produces Google Analytics row ACTIVE, data-driven attribution,90-day lookback. Connected services now3Linked: Google Ads, Google Analytics and WooCommerce. No budget/campaign activation or new website tag. Link/Active status verified; no real purchase was submitted or claimed tested.

Additional ecosystem finding: the direct Analytics > Google Ads product-links table has0links, distinct from existing Merchant↔Ads connection. Prepared the only existing Roun Groun Ads account in the native wizard; Personalised Advertising OFF; Allow access to Analytics features from Ads OFF; recommended auto-tagging selected. Reached Review and submit but did NOT Submit. This shares Analytics conversion/reporting data to another destination and the UI names applicable service terms/creator metadata; requested one specific confirmation at this concrete final step. No repeat approval asked for the already-authorized Analytics↔Merchant link. Keep draft available and do not count the Ads link as completed while awaiting answer.

## Checkpoint 14 — final cross-policy and layout readback

Fresh browser comparison of all four current policies: Shipping and Terms main text exactly unchanged; Returns and Privacy differ only as planned/saved. Old fixed refund-credit promises absent. All four document widths1348px within1363px viewport, no horizontal page overflow. Desktop visual checks showed consistent type/spacing in the changed cards; responsive CSS and existing navigation/IDs were not altered. Direct Analytics→Ads wizard remains on unsubmitted final review, awaiting the separate confirmation; existing Analytics↔Merchant purchase source Active and three Merchant services Linked remain the completed result. No claim that a new real purchase or campaign conversion was tested.

## Checkpoint 15 — specific Ads approval / exact pre-save plan

## Approved Ads-link execution plan — 4 December

The owner explicitly confirms: "Analytics → Google Ads link - go ahead and link that". This is the specific approval requested for the prepared existing-account conversion/reporting link and displayed terms/creator-record notice. Do not ask for it again.

Native draft reset to the first step after the session pause; no link exists yet. Recreate the SAME single existing Roun Groun Ads-account selection, auto-tagging ON, Personalised Advertising OFF, and "Allow access to Analytics features from within Google Ads" OFF. Final review must match these settings before Submit. Do not activate campaigns, change spend, import duplicate conversions, add tags or grant other access.

Standing policy review completed again before the related disclosure edit: all four current policy pages read; Returns5137, Shipping3194, Privacy4944, Terms19125 visible characters. Only Privacy needs the newly approved destination named. Shipping/Returns timings and Terms' privacy referral remain consistent and will not be edited.

Exact Privacy page509 source replacements BEFORE Save:
1. "We share this measurement data between Google Analytics and Google Merchant Center to understand product performance and conversions." → "We share this measurement data between Google Analytics, Google Merchant Center and Google Ads to understand product performance and conversions."
2. "Browser and cookie identifiers may also be used for measurement." → "Browser, cookie and ad click identifiers may also be used for measurement."

Both native needles match once. Source34934→34956characters; complete HTML tag sequence identical, preserving styles/scripts/headings/links/anchors/components. Prior native revision1691 is available. Save/verify disclosure first, then perform approved Ads linking and confirm Completed/status/settings after reload. Google's current primary link guide confirms data flow and possible reporting delay; no actual purchase/conversion is claimed tested. Update this conversation, policy report, dedicated GMC log and PR99 after verification. Main remainsff256000f810d06e2db68bfae0105044153c7606; open issues through99 reviewed, no new declared overlapping task.

## Checkpoint 16 — approved direct Analytics/Ads link completed

Recreated the session-reset draft for the SAME single existing Roun Groun Ads account. Native final review confirmed Personalised Advertising OFF, extra Analytics feature/edit access OFF, and recommended auto-tagging selected. Submitted once using the owner's specific approval; Google displayed LINK CREATED / Link created successfully. Completed tab now1; Approval needed0, Request sent0. Fresh reload preserved the completed row and personalizationDisabled. Link detail readback shows all five Ads-linked groups asViewer; no Editor/Marketer role grant. Auto-tagging ON was the submitted native choice; no separate Ads account-settings mutation/inspection or campaign action was performed. No duplicate link, new purchase action, tag, remarketing audience, spending or real purchase.

Privacy amendment saved BEFORE linking:34934→34956characters, exact two text replacements recorded in the policy report. Fresh native editor reload equals prepared source; new revision1693, prior1691. Full HTML tag sequence unchanged. Public Privacy explicitly names Google Ads and ad click identifiers. Final fresh main-text comparison confirms Returns, Shipping and Terms exactly unchanged from this pass; all four pages fit within the checked desktop viewport with no horizontal page overflow. No new mobile viewport rendering claim.

Both previously pending connection permissions are now fulfilled. Remaining checkout blank-URL persistence, no-print pickup label representation and unavailable Brand management are separate documented Google limitations. Paused Ads remain outside activation/spend scope. PR99 remains open/unmerged for review; do not imply approved links are still awaiting permission. Exact link creator email, private account IDs and role-detail URLs are intentionally omitted from public Git.
