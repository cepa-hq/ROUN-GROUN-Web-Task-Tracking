# Roun Groun store inspection — 29 November 2026

Reference site: https://roungroun.com/ . This was a read-only inspection. No website code/settings, carts, orders, payments, customer records or submitted forms were changed. Browser zoom was restored to 100% after responsive checks.

## Coverage and limits

Inspected all 17 unique URLs in the three production sitemaps (18 entries, because Shop occurs twice); all six product pages; all 43 parent-product gallery images; public Store API product data and product JSON-LD; home, About, Contact, three collection archives, four policies, guest account/password-reset entry, empty wishlist/cart/checkout, feedback login redirect, a deliberately missing URL, filtered/sorted shop and search. Also enumerated all 15 published pages through the public pages API and checked the additional guest return/cancellation entry pages. Checked available/unavailable stove colours through the UI. Public posts API returned an empty list. Reviewed staging Site Health separately; that connector is not production.

Desktop browser interactions: brand-film dialog open/close, search for bands, quick look, home collection switching, shop category/price filtering, descending price sorting with filters retained, band colour selection and PIN lookup for 560001. Narrow responsive checks used browser zoom to obtain an actual 340 CSS-pixel layout, not a physical phone or mobile user agent: two-column shop before/after filtering, mobile menu, and no-results search. No horizontal document overflow was found on those two shop states. Sort label accessibility did regress at this width.

Excluded: real checkout submissions, payment success/failure/webhooks, emails/WhatsApp delivery, customer login/Google login completion, private order/return/refund data and bank-detail access controls, feedback completion/reward fulfilment, callback submission and full keyboard/screen-reader/physical-device testing. A public inspection cannot certify these. Network timeouts were retried with longer tolerances; they were not counted as site failures. No live Google ranking or actual Google-chosen logo assertion is made.

## Product information discrepancies

| ID | Priority | Location | Observed discrepancy / missing information | Required action |
|---|---|---|---|---|
| P01 | High | Drop-set pin gallery, size selector | Gallery image explicitly says **9.8 mm rod width**; selectable larger size is **9.5 mm**. The page itself acknowledges the filename, but the discrepancy is also printed in the image. | Measure the sold variant and align image, selector, stock and specifications. |
| P02 | High | Drop-set pin specifications / JSON-LD | Visible item weight **70 g**; Product structured data **0.45 kg (450 g)**. No item-versus-packaged distinction explains it. | Verify which measurement is correct and label any packaged weight separately. |
| P03 | High | Resistance bands description / gallery | Text says exact resistance forces are unspecified; the pink/red image lists **10–15, 20–25, 30–35, 35–40 and 40–45 lb**. | Verify the values and test stretch conditions; maintain one specification. |
| P04 | Medium | Resistance bands weight | Image lists individual weights **14 + 16 + 18 + 29 + 31 = 108 g**; the page says **250 g (set)**. | Explain any packaging/variant difference or correct the weights. |
| P05 | High | Liquid chalk gallery | Prominent **2-second dry** claim, while the same information graphic tells customers to leave it **10 seconds** for alcohol to dry. | Give one usable drying instruction, with conditions if necessary. |
| P06 | High | Liquid chalk gallery / current care text / old API description | Images promise sensitive-skin friendliness; old public description promises no irritation/all skin types. Current page advises skin-test guidance and stopping after an allergic reaction. | Remove unconditional suitability promises and obtain formulation-specific substantiation. Colophonium is among the allergens listed by the NHS source below. |
| P07 | Medium | Liquid chalk gallery | **10 times better grip**, **350+ lifts**, **absolute 0 residue**, **100% clean**, and no white marks are presented as broad measured outcomes; no comparator, dose or test method is supplied. Current text instead calls servings an estimate. | Verify each quantitative/absolute claim and qualify or remove unsupported claims. |
| P08 | Medium | Tote gallery / written care | Imagery prominently sells waterproof use; written care says material resistance does not establish a watertight closure. | Make the whole-bag limitation clear in the graphic as well as the text. |
| P09 | Medium | Tote gallery / public old description | Gallery says **Perfect for Restricted Venues** and depicts stadium/theatre use; old description says venue-approved. Current care correctly says entry rules vary. | Remove any suggestion of blanket venue approval. |
| P10 | Medium | Whistle gallery / care | Graphic says **Zero Maintenance**; page instructs rinsing, drying and clearing the air passage. | Say low maintenance and include the actual care steps. |
| P11 | High | Public WooCommerce Store API | All six long product descriptions still expose obsolete Flatsome shortcodes and earlier marketing copy although the visible product pages have been rebuilt. Example route: `/wp-json/wc/store/v1/products?per_page=100`. | Update the underlying product descriptions as well as the display layer; preserve verified specifications. This is public product data, not a customer-data leak. |
| P12 | High | Same public old product data | Old copy still includes chalk universal skin suitability, pin universal compatibility, stove military/special-forces safety claims and tote venue approval. Bands still recommend oil/petroleum jelly without supplier evidence reviewed here. | Reconcile the source descriptions with current warnings. Validate care instructions against the actual supplier manual; this review does not establish that the oil instruction is safe. |
| P13 | Medium | Product JSON-LD / visible tables | Stove longest listed folded dimension **25 cm**, schema depth **23 cm**. Chalk visible **11.5 × 5 × 3.5 cm**, schema dimension values **12, 5, 3**. Tote visible body dimensions **30 × 7 × 23.5 cm**, schema values **30, 5, 23.5**. Band visible length **31.5 cm**, schema depth **31 cm**. Pin visible overall length **15.5 cm**, schema depth **20 cm**. | Verify dimensions and distinguish package dimensions from product dimensions. Do not assume either side is the true measurement. |
| P14 | Medium | Resistance bands specifications | Thickness is merely **Incremental**, although an image provides five numeric thicknesses. The page does not explain whether its stated loop length is flat length or circumference. | Supply verified dimensions in text, with units and measurement meaning. |
| P15 | High information gap | Drop-set pin | The page explicitly says the maximum load rating is unavailable. For a weight-stack accessory this leaves an important buying/compatibility question unanswered. | Obtain the manufacturer load limit and compatibility instructions. Do not invent a rating. |
| P16 | Medium information gap | Camping stove | Fuel-can size is given, but the exact compatible connector/cartridge standard is deferred to the manual. Package copy only says fuel is not listed, rather than clearly confirming whether it is included. | Confirm the compatible cartridge before purchase and state fuel included/not included explicitly. |
| P17 | Medium data ambiguity | Camping stove | Country of origin is listed as **India & PRC**, without explaining manufacture versus assembly or a variant-specific origin. | Confirm the actual origin wording for the supplied units. |
| P18 | Medium information gap | Whistle specification introduction | The page promises dimensions/materials/contents together, but the table omits dimensions and weight, although structured data contains measurements. | Verify and expose the relevant product measurements; do not blindly copy schema values. |
| P19 | Medium claim needing evidence | Camping stove gallery | **Military grade build**, strength/reliability and other performance assurances remain in images; a named standard or test basis is not supplied. | Obtain supporting evidence or use specific, verifiable material/features wording. This is an evidence gap, not proof that the product fails. |

## Policy, privacy and customer instructions

| ID | Priority | Location | Finding | Action |
|---|---|---|---|---|
| C01 | High | Privacy policy, information use | Says supplied personal information is used **only to fulfil the order**. The store also offers accounts, callback requests, reviews and a feedback system; those purposes are not explained by that promise. | Describe the actual separate uses, records, access, retention and relevant providers after checking implementation. |
| C02 | Medium | Privacy policy | Uses a male/female registration example, while the visible registration form asks for email/password and offers Google sign-in; no gender field appears. | Replace the misleading example with actual aggregate data practices. |
| C03 | Medium | Privacy policy, Cookies | Browser instructions reference **Tools > Internet Options > Privacy**. This does not give usable steps for current common mobile browsers. | Use current, browser-neutral cookie guidance. |
| C04 | High | Terms section 6 | Asks customers to update **credit-card numbers and expiration dates** in their account. This conflicts with the intended Razorpay-handled payment model and gives no relevant account workflow. | Explain account/contact details separately from payment-provider data. |
| C05 | Medium, requires implementation confirmation | Terms section 2 | States non-payment content may be transferred unencrypted. Production public pages use HTTPS; the broad clause does not explain a real transfer or distinguish infrastructure practices. | Verify actual data transfers before retaining or rewriting this statement. This audit did not find an unencrypted customer-data transfer. |
| C06 | Medium | Returns policy | Prominent unconditional seven-day wording appears before exclusions; it does not tell customers that eligibility can depend on item-specific terms. | Qualify the headline summary and keep it synchronized with product settings. A backend return-window mismatch was not tested here. |
| C07 | Medium | Returns policy, refund destination | Explains original-method refunds for prepaid orders and bank accounts for COD; does not explain UPI or prepaid fallback destinations from the requested refund ecosystem. | Reconcile policy with the actual enabled refund choices. Public inspection cannot verify private stored destinations. |
| C08 | Medium | Returns policy, start a return | Claims a **single click** takes care of cancellation and return. Cancellation and return are different processes; eligibility, items, reasons and approval can require more steps. | Describe request submission, checks and approval separately. |
| C09 | Medium | Privacy, Terms, Returns | Direct support email/phone/address text is repeated outside Contact, contrary to the owner's explicit centralized-contact requirement. | Link to Contact. Obtain content approval where policy wording must remain unchanged. |
| C10 | Medium claim needing evidence | Shipping sustainability section | Says packaging is **100% reusable** and also **100% compostable** without identifying components, certification or disposal conditions. | Verify the actual packaging materials and clarify the scope of each claim. Not a finding that packaging is falsely described. |

## Navigation, responsive behaviour, brand and SEO

| ID | Priority | Location | Finding | Action |
|---|---|---|---|---|
| U01 | Medium | Shop, shopping-information strip | **Detailed information on every product page** links to About, not a product or the collection. | Change the destination or label so the two agree. |
| U02 | Low | Filtered Shop/category hero | **Explore all products** only jumps down to the current filtered collection; it does not show all six products. | Use “View this collection” or link to an unfiltered shop. |
| U03 | Medium accessibility | Mobile Shop sort | At 340 CSS px, the visible Sort products label is hidden from the accessibility tree and the select has no replacement accessible name. Desktop exposes a name. | Keep a screen-reader label or explicit accessible name when hiding the visual label. |
| U04 | Medium | Camping stove breadcrumb | Shows **Home > Uncategorized** while the product is sold under Camping and outdoor essentials. The public Uncategorized archive also contains one product. | Correct the primary breadcrumb/category assignment. The archive is already noindex. |
| U05 | Low | Organization logo / browser icon | Organization JSON-LD uses the older 512px gradient asset; browser/apple icons use newer brighter 115-master assets. They render with different saturation and visual scale. | Align the approved brand asset family. Both files load and are transparent; no broken-icon claim or claim about what Google currently displays. |
| U06 | Low | XML sitemaps | Shop appears in both page and product sitemaps with different lastmod dates. | Deduplicate if practical and make modification signals consistent. This alone is not an indexing blocker. |
| U07 | Low editorial/legacy issue | Product URLs | Current public slugs still contain removed assertions such as **safest**, **military-grade**, **100-waterproof**, **stadium-approved**, and **canvas** for a PVC bag. | Review deliberately; changing URLs requires redirects and link/canonical updates. Do not casually rename live URLs. |
| U08 | Low | Returns heading | The page visibly repeats **RETURN AND REFUND POLICY** immediately above its main heading. | Remove the redundant title treatment. |
| U09 | Medium | Cancellation request page | Assistance copy asks whether the customer is past the **return window** on a page dedicated to cancelling before dispatch. | Use cancellation/dispatch-specific assistance text; keep return guidance on the return page. |

## Small copy and image errors

These are visible content issues, not checkout failures.

| Location | Current text / problem | Suggested direction |
|---|---|---|
| Category, navigation, breadcrumbs | “Gym Tools & Equipments” | “Gym Tools & Equipment”. |
| Band resistance graphic | “5 RESISTANCE LEVLES” | “5 RESISTANCE LEVELS”. |
| Band benefits graphic | “GROOMING LEG LINES”, “STRENGTH OUTREACH ABILITY”, “STRENGTH MUSCLE TRAINING” | Rewrite in plain English using supported training benefits; avoid guaranteed body-shape outcomes. |
| Chalk carry graphic | “EASY TO CARRY EVERYWHERE ANYWHERE” | Remove duplicated meaning. |
| Chalk carry graphic | “Applicator designed to reduce waste, and not pour more chalk than necessary” | Describe how to dispense a small amount clearly. |
| Chalk formulation graphic | “We have disclosed all ingredient”; awkward “Has been used with almost no additives to salt” | Correct grammar and match the real ingredient declaration. |
| Stove feature graphic | “Compact When Closed takes less place in luggage!” | “Compact when folded; takes up less space in your bag.” |
| Stove manual graphic | “Step wise”, “body counter clockwise”, “Then close the stove body again” | Edit for clear sequence and verify every instruction against the supplied manual. |
| Tote venue graphic | “Ideal for anytime Anywhere” | Natural casing and wording; remove the implication of universal venue entry. |
| Review rating filter, all products | “1 stars” | “1 star”. |
| Returns introduction | “territory or INDIA” | “territory of India”. |
| Returns exclusions | “Apparels”, “equipments”, “one-time use product. cannot be returned” | “Clothing”, “equipment”, and one complete sentence. |
| Returns body | Spaces before question marks, “Yes ,”, inconsistent non-returnable spelling | One consistent punctuation/style pass. |
| Privacy introduction | “Congratulations, You’re one of the very few who made it here !!” | A calm, clear privacy introduction; current tone trivializes the subject. This is an editorial judgment. |
| Privacy collection text | “submitted on the roungroun.com” | “submitted on roungroun.com”. |
| Privacy information-use text | “Non-identifying and aggregate information is used ... and may share it” | Supply a subject and describe the real sharing practice. |
| Privacy cookies text | “Some features that uses cookies” | “Some features that use cookies”. |
| Shipping hero | “Checkout our shipping policy”, “We offer free shipping !!!”, “So what’s stopping you !” | “Check our shipping policy”; reduce surplus exclamation marks. |
| Shipping territory | “orders from the INDIA” | “orders within India”. |
| Shipping sustainability | “materials also contains”, “for each products” | “materials also contain”, “for each product”. |
| Shipping tracking | “Whatsapp” | “WhatsApp”. |
| Terms section 5 | “at anytime” | “at any time”. |
| Terms section 10 | “To view Roun Groun Privacy Policy.” | A complete link instruction, e.g. “Read our Privacy Policy.” |
| Terms section 14 | Repeats “harmless” around the list of protected parties | Remove the redundant occurrence during an approved policy edit. |

## Checks that worked / findings deliberately not alleged

- All 17 unique sitemap pages responded successfully after network retries. A fabricated missing URL returned a real 404 with noindex.
- Production robots allows public crawling and declares the production sitemap. Staging robots says Disallow: /. No current production crawl-block finding.
- Sampled production canonical URLs and public navigation stayed on production; the about and legacy returns paths redirect correctly. Main store pages indexable; cart, checkout, account, wishlist and search excluded from indexing as expected in this sample.
- Browser, Apple and structured-data logo assets loaded; favicon PNG corners are transparent. Their visual mismatch is an asset-consistency issue, not an opaque-background claim.
- Store API and product JSON-LD prices agree on all six products. Whistle is consistently out of stock across sampled surfaces. The tote discount calculation (₹350 / approximately 39%) is correct.
- Home camping category switch returned stove, tote and whistle. Shop gym category with ₹400–₹1,000 returned chalk and bands. Descending price sorting retained the filter and put ₹699 before ₹489.
- At 340 CSS px, both unfiltered and filtered shop used the same compact two-column cards; product headings were 13px and approximately 134.5px wide. Document scroll width was 337px versus a 340px viewport. This did not reproduce the earlier filtered-mobile-style regression.
- Mobile menu open/close and search no-result state worked. Desktop search for bands returned one relevant item; quick look opened and closed. No broken images were detected on the browser-sampled product/contact pages; all 43 gallery image downloads decoded successfully.
- Band colour selection updated stock. PIN 560001 lookup returned an estimated delivery date, 1 December 2026. The date was not independently validated against a courier shipment.
- Stove Khaki is out of stock, Matte White in stock; UI messages and Buy now enabled/disabled state changed accordingly. There was no purchase or attempted out-of-stock add-to-cart.
- Feedback guest link redirects to the website My account with a survey return destination, not WordPress wp-login. Post-login redirect was not tested.
- Source contains hidden modal copy, font license text, fallback strings and transient loading messages. These were not reported as visible duplicate text or faults. Privacy quick-find numbers are corrected by the rendered UI; not reported as a live numbering bug.

## Staging-only maintenance observations

The connected WordPress site is testarea.roungroun.com. Its Site Health returned 19 good / 5 recommended / 0 critical: 33 plugin updates available, one theme update, PHP 8.2.36 below its recommended 8.3+, no persistent object cache, and no page cache detected (median response test 488ms, below its 600ms target). These are staging maintenance recommendations, not evidence of current live vulnerabilities or checkout failure. No updates were applied. Historical Rank Math redirections-table errors in the log were dated 21 November; no current recurrence was established, so they are not counted as a present production fault.

## Source map / checkpoint

- Main product URLs and image files: `public-evidence.json`, keyed by product ID 77 (pin), 938 (chalk), 1044 (whistle), 1063 (tote), 1099 (bands), 1197 (stove).
- Current public data: https://roungroun.com/wp-json/wc/store/v1/products?per_page=100 . Old long descriptions were present in the fresh response; they are not merely cached search results.
- Policies: https://roungroun.com/privacy-policy/ ; https://roungroun.com/terms-and-conditions/ ; https://roungroun.com/refund-returns/ ; https://roungroun.com/shipping-policy/ .
- NHS primary source on colophonium among tested allergens: https://www.uhsussex.nhs.uk/resources/patch-testing/ . This is evidence against universal suitability assurances, not a diagnosis or proof of an adverse incident with this product.
- Coordination issue: https://github.com/cepa-hq/ROUN-GROUN-Web-Task-Tracking/issues/84 . No site code parts altered; documentation and read-only inspection tooling only.

The first remediation priorities are the pin dimensions/weight, contradictory resistance-band specifications, chalk safety/drying claims, the stale public product descriptions, and privacy/payment-account wording. Merchant measurements, supplier documentation and actual privacy/refund implementation must determine the replacement facts.
