# Installation and Settings

## Installation

This extension requires Composer: it depends on `league/html-to-markdown`, which the TER package does not include. Install it with `composer req b13/ai-bots-love-markdown`.

After installation, add the site set to your site configuration:

```yaml
dependencies:
  - b13/ai-bots-love-markdown
```

## Site Settings

The extension provides the following settings that can be configured per site:

| Setting                                          | Default                                              | Description                                                                                                                                                |
|--------------------------------------------------|------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `ai_bots_love_markdown.enableContentNegotiation` | `true`                                               | Enable content negotiation via `Accept: text/markdown` header                                                                                              |
| `ai_bots_love_markdown.enableDiscoveryTag`       | `true`                                               | Add `<link rel="alternate">` tag to HTML pages for Markdown discovery                                                                                      |
| `ai_bots_love_markdown.enableLinkHeader`         | `true`                                               | Send the same URL as HTTP `Link` header on HTML pages that have the discovery tag (RFC 8288)                                                               |
| `ai_bots_love_markdown.pageTypeSuffix`           | `ai-bots-love.md`                                    | PageType Suffix for Markdown link                                                                                                                          |
| `ai_bots_love_markdown.pageTypeTypeNum`          | `2026`                                               | PageType TypeNum for Markdown link                                                                                                                         |
| `ai_bots_love_markdown.removeElements`           | `script style nav footer aside form iframe noscript` | Space-separated HTML tags stripped from the markdown output. `<header>` is intentionally not included — article-level `<header>` regions often hold the H1 |
| `ai_bots_love_markdown.excludedDoktypes`         | `3,4,6,7,199,254,255`                                | Comma-separated page doktypes that never produce a Markdown alternate response. Default covers TYPO3 system doktypes (external link, shortcut, mountpoint, sysfolder, recycler, etc.) |
| `ai_bots_love_markdown.cacheable`                | `true`                                               | Allow CDN / reverse-proxy caching of Markdown responses. Disable to force every hit through to the origin — required when you want to count AI-bot deliveries accurately (e.g. via `b13/ai-bot-tracker`). When `false`, `Cache-Control: private, no-store` is set on Markdown responses |

To override these settings, add them to your site's `settings.yaml`:

```yaml
ai_bots_love_markdown.enableContentNegotiation: true
ai_bots_love_markdown.enableDiscoveryTag: false
ai_bots_love_markdown.pageTypeTypeNum: 1778074315
ai_bots_love_markdown.pageTypeSuffix: 'foo.md'
ai_bots_love_markdown.removeElements: 'script style nav footer aside form iframe noscript header'
ai_bots_love_markdown.excludedDoktypes: '3,4,6,7,199,254,255,37,38,41'
ai_bots_love_markdown.cacheable: false
```

## Per-Page Opt-Out

Editors can disable the Markdown alternate for individual pages via the page property
**Disable Markdown version** (TCA field `pages.markdown_version`, default on, rendered
inverted in the BE so the toggle reads as "disable"). When the toggle is turned on, the
`<link rel="alternate">` discovery tag is stripped from the HTML response and any direct
request to `.md` / `Accept: text/markdown` returns the regular HTML.
