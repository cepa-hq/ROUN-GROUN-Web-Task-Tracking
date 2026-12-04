# Policy changes — 4 December 2026

Task RG-98. Owner explicitly authorized refund wording, Google ecosystem connection and standing cross-policy review. This file is the pre-save record; verification is appended after saving. No broader policy rewrite.

## Cross-policy review

| Policy | Reviewed current live page | Decision and reason |
|---|---|---|
| Returns & Refunds | https://roungroun.com/refund-returns/ | Update at-a-glance, FAQ 04 and FAQ 05 to separate one-day return processing from bank-dependent refund receipt. Keep eligibility, receipt/inspection, approval, original payment routing, verified COD bank form, email notification, 7-day window, pickup and free shipping conditions. |
| Privacy | https://roungroun.com/privacy-policy/ | Align the existing information-use and cookie text with authorized Analytics/Merchant purchase reporting. Clarify Razorpay credential handling consistently with Terms. |
| Shipping | https://roungroun.com/shipping-policy/ | Read in full; no edit. Its 1–2-business-day outbound handling, transit/delivery timings, and damaged-parcel support describe different stages and do not promise bank credit. |
| Terms & Conditions | https://roungroun.com/terms-and-conditions/ | Read in full; no edit. It already refers to Returns and Privacy, identifies Razorpay credential handling, and does not repeat the changed refund timing. |

## Return-policy exact replacements

Native WP page 10, existing Custom HTML block. Before source 35,154 characters; prepared source 35,313 characters. Each needle matches exactly once. Complete HTML tag sequence is unchanged. No CSS, SVG, scripts, IDs, classes, headings, links, layout or assets changed.

| Before | After |
|---|---|
| 2–3 business days | 1-day return processing |
| Refunds to the original payment method are typically processed in this period. | We process received returns within 1 day. Refund arrival depends on your bank. |
| a refund will be processed once we receive the returned item and complete an inspection to ensure it meets our return criteria. | once we receive your returned item, we process the return within 1 day and check that it meets our return criteria. |
| Refunds to your original payment method are typically processed within 2-3 business days—because we know every moment counts for our community of go-getters. | If approved, we initiate your refund. The time for the money to reach your account depends on your bank's working days, payment-provider processing and support for instant payments. |
| the refund will be credited back to the original payment method within 2 - 3 business days after the return is received and approved. | approved refunds go back to the original payment method. After initiation, bank working days, payment-provider processing and instant-payment support determine when the money reaches your account. |
| Once verified, the refund will be transferred to your account within 2 business days. | After the return is approved and your details are verified, we initiate the transfer. Arrival depends on your bank's working days and support for instant payments. |

## Privacy-policy exact replacements

Native WP page 509. Before source 34,494 characters; prepared source 34,934 characters. Each needle matches exactly once. All headings, section IDs/anchors, styles, SVGs and scripts unchanged. Only the obsolete inline emphasis around the aggregate-only claim is removed and one inline Google data-use link added; existing page components remain.

1. Payment line:
   - Before: Credit/Debit Card Information/and or any other payment mode (By our payment partner - Razorpay)
   - After: Payment credentials are handled by Razorpay. Roun Groun does not collect or store card numbers, CVVs or card expiry dates.
2. Order use:
   - Before: the information you provide about yourself, your company, or others on your behalf will be used only to fulfil the order.
   - After: the information you provide about yourself, your company, or others on your behalf is used to fulfil your order and provide related account and customer support.
3. Service-provider sharing:
   - Before: We do not share this information with outside parties except to the extent necessary to complete an order.
   - After: We share information with service providers to fulfil orders, provide support and measure website and purchase activity as described below.
4. Aggregate-only example/absolute identification claim:
   - Before: Non-identifying and aggregate information is used to improve our website and may share it with advertisers. For example, we may tell an advertiser that X number of individuals visited a particular area on our website. Y number of men and Z number of women filled out our registration form. Still, we would not, at any cost, disclose information that could identify those individuals.
   - After: We use Google Analytics to understand website use and purchases. Purchase events may include an order reference, purchased items, value and currency. We share this measurement data between Google Analytics and Google Merchant Center to understand product performance and conversions. Browser and cookie identifiers may also be used for measurement. This reporting does not need your card credentials or bank/UPI refund details.
   - Inline reference added: How Google uses information from sites that use its services — https://policies.google.com/technologies/partner-sites (new tab, noopener/noreferrer).
5. Cookie sentence retained and extended:
   - Before: The Customer can turn off cookies within their browser.
   - After: The Customer can turn off cookies within their browser. Analytics cookies and similar identifiers may also be used to measure website use and purchases. Browser cookie controls can limit this measurement.

Existing rights, support-email handling, opt-out language, security clauses, contact details and other privacy terms are preserved. This copy does not assert a new consent widget or tag implementation exists, nor guarantee universal anonymity. No new tags or advertising signals enabled by this text change.

## Research and important distinction

Reviewed current canonical primary documentation: Razorpay Normal Refunds (https://razorpay.com/docs/payments/refunds/normal), Instant Refunds (https://razorpay.com/docs/payments/refunds/instant), Google Merchant key-event setup (https://support.google.com/merchants/answer/14166401), Google Analytics PII guidance (https://support.google.com/analytics/answer/6366371) and Google partner-site data use. Current Razorpay canonical timing differs from older cached CDN summaries; no copied fixed numerical credit promise was introduced. One-day Roun Groun return processing is the owner's commitment, distinct from provider/bank stages.

Google's optional refund-receipt Days field remains blank because there is no fixed bank-credit maximum. Do not enter 1 there. The unresolved native no-print-pickup label representation is not fixed by changing the website text.

## Rollback

Use native revisions: Returns prior revision 1690; Privacy prior revision 1686. Prefer reversing only the exact replacements above so later unrelated work is not overwritten. Fresh saved-source equality, rendered wording, overflow/section checks and source parity for unchanged policies remain to be verified after Save.

## Saved-source and live verification — completed

- Privacy native Save: Page updated; fresh reload exact34934-character match; new revision1691.
- Returns native Save: Page updated; fresh reload exact35313-character match; new revision1692.
- Live Privacy sections01/02/06 and Returns FAQ04/05 show intended wording; old fixed refund-credit promises absent from Returns.
- Existing components visually inspected on desktop: contained text, preserved spacing/fonts/sections and link styling. No newly tested mobile viewport claimed; styles/responsive rules unchanged by exact source comparison.
- Existing Analytics property linked after the disclosure save, with owner approval. Merchant Center reports Active purchase source; existing Ads/Woo links preserved. This proves connection status, not a newly tested real purchase.

- Final cross-policy browser comparison: Shipping and Terms visible main content are byte-for-byte identical to their pre-change text; Returns and Privacy contain the declared edits. All four pages have document width1348px within a1363px viewport, with no horizontal page overflow in the checked desktop view. No old fixed refund-credit promise remains in Returns.

## Additional approved Ads disclosure — pre-save record

Owner approved the direct Analytics→Google Ads reporting link. Re-read all four current policies; Returns, Shipping and Terms need no wording change. Privacy source34934→34956characters with all HTML tags unchanged. Exact two replacements:

| Before | After |
|---|---|
| We share this measurement data between Google Analytics and Google Merchant Center to understand product performance and conversions. | We share this measurement data between Google Analytics, Google Merchant Center and Google Ads to understand product performance and conversions. |
| Browser and cookie identifiers may also be used for measurement. | Browser, cookie and ad click identifiers may also be used for measurement. |

Reason: name the newly authorized reporting destination and ad-click measurement IDs; not a new remarketing/personalization promise. Prior native revision1691. Save verification pending; other pages/layout/conditions unchanged.

## Additional Ads disclosure — save verified and link completed

- Native Privacy Save returned Page updated. Fresh source reload exactly matches34956characters; new revision1693 (prior1691). All HTML tags/styles/scripts/anchors unchanged.
- Live text names Google Ads alongside Analytics/Merchant Center and adds ad click identifiers. No other policy clauses changed.
- After this amendment, Returns, Shipping and Terms visible main text exactly matches the pre-amendment capture. All four checked pages fit the1363px viewport (document width1348px) without horizontal overflow.
- The owner-approved direct Analytics→Google Ads link was created successfully. Completed(1), no pending approval; personalizationDisabled after reload; all linked Ads role groupsViewer. Recommended auto-tagging was submitted ON. No new conversions, remarketing audiences, campaigns or spend configured.
- Roll back only these two exact Privacy phrases if required; native prior revision1691 also exists. Unlinking would use the native Google Ads-link controls only if the owner requests it. No rollback performed.
