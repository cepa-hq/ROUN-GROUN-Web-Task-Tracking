# RG-94 — Richer Roun Groun email design

2 December 2026. Owner requested more fun/modern/rich visual design, stronger branding and straightforward wording after rejecting RG92 samples. Agent codex-email-rich. Coordination94. Branch agent/codex-email-rich/rg-94 from main ff256000f810d06e2db68bfae0105044153c7606. RG92/PR93 is our prior baseline, not another agent's active ownership. No production edits, messages, new plugins or persisted sample orders.

## Actual changed file / rationale

Existing `wp-content/plugins/roun-groun-checkout-studio/roun-groun-checkout-studio.php` only, 1.3.6→1.3.7. All non-email bootstrap code preserved apart from version. New presentation replaces RG92's conservative wrapper styling after owner review.

- Approved bright RG logo loaded dynamically from native site icon (media1656), with a stacked ROUN/GROUN wordmark. Visible brand name remains if images are blocked.
- Four-colour accent rail, burgundy hero, vivid status pill and small geometric parcel/status motif. Lime for received, pink cancellation/failure, sky blue shipped/completed, lavender refund/reset, amber on-hold. Status words carry meaning independent of colour.
- Larger80px product images (60mobile), softly coloured rounded item rows, better hierarchy/spacing, distinct dark total panel, bright high-contrast pill buttons, lavender assistance panel. No new fonts, GIFs, animation or third-party assets/scripts inside emails. Layout uses native tables with inline CSS and graceful square-corner fallback.
- WC_Emails fires woocommerce_email after registering its header/footer callbacks. Only those exact two native HTML wrapper callbacks are replaced; all body/details/meta/extension hooks remain. Already-initialized mailer covered using did_action. Third-party callbacks not removed. Plain templates don't invoke HTML wrappers; their footer filters remain untouched. Multipart's text alternative is preserved.
- Native after_order_table hook adds one View/Review order CTA only for HTML WC_Order objects. Links come from native methods: admin edit; registered account view; guest verified order receipt. No fabricated order IDs, keys or password URLs. No email enabled flags/recipients/subjects/statuses/transport changed.
- Native line names/quantity/variations/SKU/fees/taxes/coupons/shipping/payment method/notes/addresses/downloads remain native. Explicit order-totals-total selector styles the grand total; a later customer-note row is not mistaken for the total. Nested item-table padding handled for future native email-improvements layouts.
- All ten synthetic gallery previews share actual shell/inliner and approved logo. Samples do not send, run gateway/status hooks or save orders. Shipping remains a labelled design concept; completed is not silently changed to shipped.

Review: https://testarea.roungroun.com/wp-admin/admin.php?page=rgck-email-samples&sample=placed

## Verification actually performed

- 28 local assertions: PHP8.2.35 syntax; bootstrap preservation; lazy email-class ordering; no send/order/settings-write APIs; exact wrapper callback replacement; plaintext item args and CTA no-output; native admin/registered/guest URL selection; escaped heading; matched shell; logo/wordmark/accent; all10 sample renders; completed-not-shipped semantics.
- Fresh full native editor baseline matched SHA25660df86454ae7d400e29646f9725998bbb000c8adcc7a42e120f78eca277af6a7. Native editor save succeeded. Reloaded full source matches exact authored result and hash below.
- All10 actual browser sample types rendered; one H1 and one logo per sample. Browser visual review desktop and390px mobile. Mobile scrollWidth390==clientWidth390; desktop shell640wide. Product cards, total, pill CTA and help panel visually checked.
- Native Woo processing preview: exactly one logo and CTA, all original dummy subtotal/discount/shipping/payment/total/note/billing/shipping fields remain. Actual total has intended dark background. Native cancelled preview renders Order Cancelled heading with new shell. Native password reset preview retains its existing reset link and singular heading/logo. No test mail sent and no sample links followed to submit anything.
- Same-day fatal log unchanged from prior RG92 preview error at08:18:53 UTC (1109bytes,one entry); no new errors from this revision.
- Captured genuine desktop viewport screenshots for placed/cancelled/shipped. Advanced full-page/clip API timed out; documented viewport capture used. No screenshot content manufactured. Screenshots are design review, not inbox/device certification.

## Limits and rollback

No Outlook/Gmail/Apple Mail inbox rendering or delivery certification. Rounded corners/object-fit/float support varies; readable native text/table/links and solid colours remain. No shipped automation implemented. Production customer cancellation disabled finding remains open from RG92 and was not changed under this staging visual task.

Restore before/roun-groun-checkout-studio.php via native editor only after checking for newer edits. No DB migration or rollback. Do not deactivate shared checkout plugin or overwrite other work. Production publication and merging remain owner-controlled.

Deployed source: 26247 bytes; SHA256 `cc4954ebd4aa0b5b7dfbb5192747499b632d4fd8d7103e70fbad38c43c435db2`.

Anonymous HTTP checks: [
  {
    "path": "/shop/",
    "status": 200,
    "critical_error": false
  },
  {
    "path": "/checkout/",
    "status": 200,
    "critical_error": false
  },
  {
    "path": "/404/",
    "status": 404,
    "critical_error": false
  }
]
