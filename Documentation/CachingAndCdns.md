# Caching and CDNs

Markdown responses share the URL of the HTML page when `Accept: text/markdown` is
used. To prevent reverse proxies from serving a cached HTML response to a Markdown
requester (or vice versa), the middleware adds a `Vary: Accept` header to every
response that goes through a site with content negotiation enabled — regardless
of whether the current request asked for Markdown.

By default (`cacheable: true`), TYPO3's page-level `Cache-Control` is preserved
on the Markdown response, so the CDN may cache. If you need every Markdown
delivery to reach the origin — typically to track bot consumption — set
`cacheable: false` and the response is sent with `Cache-Control: private,
no-store`.
