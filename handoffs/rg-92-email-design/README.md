# RG-92 — Email audit and staging design

Date: 2 December 2026. Agent: codex-email-design. Coordination #92. Branch: agent/codex-email-design/rg-92. Base main ff256000f810d06e2db68bfae0105044153c7606. No production writes, messages, persisted sample orders or new plugins.

## Production audit — read only

Production verified in a signed-in browser at roungroun.com/wp-admin, separately from the staging connector.

- Manager new/cancelled/failed order alerts enabled. Return-request/cancellation-request manager alerts enabled.
- Customer processing, on-hold, completed, refunded, failed, note, account and reset notifications enabled.
- **Customer cancelled-order email disabled**, verified directly on its individual settings screen (unchecked woocommerce_customer_cancelled_order_enabled). Therefore standard notifications for eligible processing/on-hold to cancelled transitions are suppressed. No production setting changed.
- Retained transactional-emails logs: 11 daily files, 22 Nov–2 Dec. New-account handoff/sent records present. Searches for “failed”, “not sent”, and “new_order”: historical skipped events (37 not-sent results) were disabled-email notices on 23 Nov. Current settings differ. Do not attribute these historic events to a current transport error or assume they were actual customer activity; staging/test history may have been carried into production.
- No current successful manager new-order handoff was established in retained records. Neither enabled settings nor PHP mail handoff proves inbox delivery. No mailbox/header/bounce evidence available; no tests sent.
- Six failed scheduled tasks: two migration callbacks without registered handlers, four personal-data cleanup timeouts. None identified as email tasks. Did not retry or delete tasks.
- Active Shiprocket 2.0.2; no separate shipped email registered in Woo email list. A shipping-mail pipeline has NOT been certified.
- No dedicated SMTP plugin visible. This alone does not establish delivery failure. Prior public DNS review found Hostinger MX/SPF and monitoring DMARC; DKIM alignment cannot be checked without a delivered header/known selector.
- Contact Form 7 form exists; mail panel inspected, no submissions. No claim of end-to-end contact-form delivery.

Remaining delivery evidence: authorized controlled sample to an owner-selected test inbox, actual receipt and headers. Do not resend real orders or change statuses to manufacture a test. Fixing production cancellation enable flag requires owner instruction; this task requested a check there.

## Staging implementation

Only existing `wp-content/plugins/roun-groun-checkout-studio/roun-groun-checkout-studio.php` changed, 1.3.5 → 1.3.6. Original bootstrap apart from version and email-class boot call preserved. New RGCK_Email_Design class contains detailed extension/rollback comments.

- Native Woo HTML templates and hooks retained. Scoped email CSS appends burgundy hero, warm paper, clear system-font hierarchy, table/address spacing, responsive layout and restrained status strips.
- HTML item arguments enable product thumbnails; quantities, names, variations, totals, tax, fees, coupons, customer notes and addresses remain native data. No payment or shipment inference.
- Status words keyed to email IDs. Processing says “Order received”, completed says “Order complete”; never claims a COD payment was collected or completed means shipped.
- HTML footer offers account/contact links, respects custom footer text and replaces only default Woo vendor credit. Legacy plain footer receives no email object: actual HTML template context is tracked with before/after hooks so plaintext is unchanged.
- Native inline CSS engine used. No new font download, animation or script in mail content. Gallery-only JS changes viewport width.
- New WooCommerce → Email samples, capability manage_woocommerce required on both gallery and direct preview frame, allowlisted samples, no-cache and frame/form CSP. Body uses invented details and read-only product images/names. Buttons inside sample bodies inactive. No stored orders/customer records, send/trigger or gateway hooks.
- Ten samples: placed, on hold, cancelled, shipped concept, completed, refunded, payment failed, manager new order, account and password reset.
- Shipped is **design only**. No new email class, sending automation, shipping status or courier event fabricated. Existing on/off settings and recipients unchanged.

Review: https://testarea.roungroun.com/wp-admin/admin.php?page=rgck-email-samples&sample=placed

## Actual verification

- 24 local assertions: PHP8.2 syntax, original bootstrap preservation, lazy Woo mailer initialization ordering, absence of sends/order/settings writes, hook scope, plaintext unchanged, HTML images, footer context/custom content, no invented unknown status, completed not shipped, real CSS newline and all ten sample renders.
- Native WordPress editor saved successfully. Full unredacted editor readback after navigation matches exact pasted source. Connector readback independently matches all non-redacted lines and file byte length; two ordinary password-related wording lines falsely redacted by connector, so full verification used native editor rather than reconstructing redacted source.
- First admin preview revealed lazy WC_Email loading; corrected mailer initialization before new WC_Email. This produced one fatal log at 08:18:53 UTC, confined to admin preview. Later same-day log unchanged (one entry /1109 bytes); all subsequent previews rendered. The stub fixture was expanded; it is not represented as full Woo integration testing.
- All ten browser sample types rendered with expected headings. Placed/cancelled/shipped/refunded plus completed/failed/manager/account/reset/on-hold checked in native frame views. Mobile geometry checks at390px and desktop760px found scrollWidth == clientWidth on checked frames. Product images loaded; 44px mobile thumbnails. Actual screenshots visually checked placed/cancelled.
- Native WooCommerce processing and customer-cancelled previews rendered through real hooks/inliner: branded heading/system font/status, original dummy items/totals/discount/shipping/payment/note/billing/shipping details and footer links present. Previews did not send. Native sender/recipient/enabled controls not changed.
- Browser CSS previews are not inbox tests on Outlook/Gmail/Apple Mail or actual devices. Rounded corners/object-fit may degrade in some email clients; core readable content and inline fallback remain.

- Anonymous HTTP regression: Shop/Checkout/Account200, missing page404, no critical-error output. Anonymous admin sample frame returns404 via existing hidden-login guard; no sample content disclosed. No auth bypass used.
- Re-run local fixture with Node plus installed @php-wasm/universal and @php-wasm/node-8-2: set RG_PHP_RUNTIME_ROOT to their node_modules directory and run check.mjs.

## Rollback / future work

Restore before/roun-groun-checkout-studio.php using the native plugin editor after checking for newer changes. No DB rollback or plugin deactivation required. Never overwrite subsequent owner changes. Production remains untouched; do not merge/publish this task without owner instruction. To expand shipped notifications, first verify authoritative dispatch event, tracking data, deduplication and customer permissions separately.

Deployed source SHA256: `60df86454ae7d400e29646f9725998bbb000c8adcc7a42e120f78eca277af6a7`, 18441 bytes.
