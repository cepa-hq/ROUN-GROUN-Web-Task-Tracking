# RG-112 production SEO/cache checkpoint

Date: 2026-12-07. User authorized correcting production SEO/cache mistakes. Changes logged in issue #112 before edits.

## Applied and publicly verified

- Rank Math General → Edit robots.txt: cleared exact `User-agent: *\nDisallow: /` custom override. Reading public flag was already enabled. Purged only `/robots.txt` through LiteSpeed Toolbox. Public response now permits crawling, retains native admin/Woo exclusions and lists production sitemap index.
- LiteSpeed Cache → Cache → Browser: enabled Browser Cache; retained TTL 31557600. Native plugin generated standard BROWSER CACHE rules. Public MP4 and application/font-woff now return `Cache-Control: public, max-age=31557600` (previously missing).
- Rank Math Status/Tools → Remove transients: cleared 3 regenerable transients. Public page-sitemap now contains Shop zero times; product-sitemap contains it once. Existing source-level duplicate exclusion is already deployed; no vendor code edits.

## Next, logged before implementation

Existing Roun Groun Performance plugin migration guard: only when configured home host is exact production and blog_public=1, suppress the known two-line blanket staging robots override on read/save. Preserve staging protection, explicit WordPress privacy, custom robots and other settings. Validate before deployment and copy same guard to staging. No new plugin or public endpoint.

## Boundaries

WP connector targets staging, so production changes use signed-in native admin UI. No order, payment, stock, price or email mutations. No bulk plugin updates. Fresh PageSpeed, route/asset/cache tests and Search Console check pending. Full final report will supersede this checkpoint. Do not clear staging robots block or enable staging indexing during publication.
