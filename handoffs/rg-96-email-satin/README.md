# RG-96 — Premium brand email redesign

Date:2December2026. Owner rejected RG94 as childish and asked for original website logos, brand-only colours, modern satin buttons/textures and premium presentation. Agent codex-email-satin. Coordination96. Branch agent/codex-email-satin/rg-96, base main ff256000f810d06e2db68bfae0105044153c7606. Previous RG94/PR95 is our rejected design baseline. Production untouched; no sends/order/settings writes or new plugins.

## Changed file and reason

Only existing `wp-content/plugins/roun-groun-checkout-studio/roun-groun-checkout-studio.php`,1.3.7→1.3.8. Email class header/footer/CSS/sample titles revised. All non-email bootstrap and native wrapper hookup, body data/hooks, plaintext safeguards, CTA ownership URL methods, enabled flags, recipients and no-send admin gallery guards retained.

- Original header wordmark confirmed in rendered website DOM: `/wp-content/uploads/2025/01/transparent-05-copy-1024x204.png`. Original footer wordmark confirmed in rendered DOM: `/wp-content/plugins/roun-groun-performance/assets/footer/46ee5a2b784aa6f44a7a.png`. Both1024x204, creamRGB239,233,225; use on burgundy for contrast. No site icon, favicon, retyped mark, drawn SVG or cartoon tile.
- Email header dynamically follows existing Core Header logo setting; verified original default supplies a fallback. Email footer uses existing website's optimised original asset. No website header/footer source or settings altered.
- Burgundy#72383d, cream#efe9e1, warm surface#fcf8f2, ink#322d29 and derived tonal borders/gradients. Removed multicolour accents, lime/pink/blue/lavender states and geometric decorations. States remain explicit words.
- Fine borders and quieter product rows,72px imagery/56pxmobile, consistent system typography, restrained totals, static tonal satin CTA gradient with inset highlight, faint CSS texture and matching branded footer. No animation, external font, GIF, new tracking or illustration.
- Real HTML order links remain native account/verified guest/admin URLs. Real Woo body templates still own product quantities, variations, totals, taxes/fees/coupons/payment method/notes/downloads/addresses and account/reset URLs. Plain variants remain native.
- Synthetic sample headings shortened to direct order/account labels. Sample details still clearly marked and buttons inactive. Shipped remains a design concept; no dispatch email class/automation or change to completed semantics.

## Actual checks

-30local assertions passed under PHP8.2.35: syntax, bootstrap preservation, lazy loading, no sends/writes, presentation hook scope, exact wrapper callback removal, plaintext/CTA guards, native registered/guest/admin URLs, escaping, both original logo paths, no favicon/retyped mark, no cartoon/SVG/non-brand accents, shell pairing and all10 local sample renders.
- Full native editor baseline hash matched RG94; editor save succeeded and exact full reload equals authored source. Native source hash below.
- Browser rendered received/cancelled/shipped/completed/refunded premium previews with original logos. Received/cancelled/shipped captured and complete HTML exported. Mobile390px preview scrollWidth==clientWidth; actual footer logo loaded on correct burgundy surface. Original PNG URLs/natural widths verified loaded.
- Native Woo processing preview retained subtotal/discount/shipping/payment method/total/note/billing/shipping fields;2original wordmarks,1order CTA,0SVGs. CTA computed background#72383d with tonal gradient. Native customer cancellation preview rendered proper heading. No preview send button used.
- Browser rapid batch navigation proved timing-sensitive; independent state checks found prior sample remained selected during two attempted transitions. Direct navigation/readback worked. Do not claim all10 browser cases certified on this revision; all10 local render cases passed, five browser sample types checked. No website data/settings mutation was used to compensate.
- Same-day fatal log unchanged from RG92 preview-only error at08:18:53UTC,1109bytes,1entry; no new fatal entry from RG96.
- Full self-contained HTML review file has three real rendered synthetic emails and embeds unmodified original logo/product-image bytes. Desktop/mobile controls are preview-only; no mail sending or stored orders. Standalone review file/screenshots delivered separately, not part of deployed source.

Review: https://testarea.roungroun.com/wp-admin/admin.php?page=rgck-email-samples&sample=placed

## Limits / rollback

No inbox delivery/client certification. Email clients that ignore gradients/texture/shadows receive legible solid burgundy/cream styling. No production edits, plugin installs, send/trigger calls, lifecycle changes or database migration. Existing production customer-cancellation-disabled finding remains for owner instruction.

Rollback by restoring before/roun-groun-checkout-studio.php in native editor after checking for subsequent edits. Do not deactivate the shared checkout plugin. Prior RG94 visual direction is superseded; no merges/publication without owner.

Deployed source 23487bytes, SHA256`34bb274220a32b5c5463b8d2194db78ab1f6f32d258fb108c0c66ec5b6bd7431`.
