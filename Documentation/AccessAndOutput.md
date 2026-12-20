# Access and Output Format

## Access Methods

1. **Accept header**: Request any page with `Accept: text/markdown` header

   ```bash
   curl -H "Accept: text/markdown" https://example.com/my-page/
   ```

2. **URL suffix**: Append `/ai-bots-love.md` to any page URL

   ```text
   https://example.com/ai-bots-love.md
   ```

## Output Format

The extension outputs Markdown with YAML front matter, extracting metadata from HTML meta tags
with fallback to TYPO3 page record data:

```markdown
---
title: "From og:title > <title> > page record"
url: "From canonical URL > request URL"
description: "From og:description > meta description > page record"
image: "From og:image (if present)"
author: "From meta author > page record"
date: 2024-01-15
modified: 2024-01-20
keywords:
  - From meta keywords
categories:
  - From TYPO3 categories
type: "From og:type (if present)"
site: "From og:site_name (if present)"
locale: "From og:locale (if present)"
---

# Page Title

Content converted to Markdown...
```

**Metadata Priority:**
- `title`: og:title → `<title>` tag → page record
- `url`: canonical link → request URL
- `description`: og:description → meta description → page record
- `image`: og:image (if present)
- `author`: meta author → page record
- `date`/`modified`: page record (crdate/tstamp)
- `keywords`: meta keywords (if present)
- `categories`: TYPO3 sys_category (from database)

## Auto-Discovery

The extension automatically adds a `<link>` tag to all HTML pages for Markdown discovery:

```html
<link rel="alternate" type="text/markdown" href="https://example.com/my-page/ai-bots-love.md" title="Markdown version" />
```

HTML pages with this tag also send the same URL as HTTP `Link` header (RFC 8288),
so agents can find the Markdown version from the response headers alone, for
example with a `HEAD` request:

```
Link: <https://example.com/my-page/ai-bots-love.md>; rel="alternate"; type="text/markdown"
```

The header is added to existing `Link` headers of other extensions. Pages
without the discovery tag, such as excluded pages, get no header. To turn it
off, set `ai_bots_love_markdown.enableLinkHeader: false`.

## Opt-In Behavior

Pages are only converted to Markdown if they contain the `<link rel="alternate" type="text/markdown">` tag.
This means:
- Pages without the site set enabled won't be converted
- You can disable conversion for specific pages by disabling the discovery tag

## Response Headers

The Markdown response includes:

- `Content-Type: text/markdown; charset=utf-8`
- `X-Robots-Tag: noindex` (to prevent indexing of Markdown version)
