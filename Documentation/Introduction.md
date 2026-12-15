# Introduction

This TYPO3 extension provides an alternative Markdown representation
of your pages for AI bots and crawlers.

This makes content accessible not just for humans and screen readers,
but also for AI systems that consume and process web content.

## Features

- Converts any TYPO3 page to Markdown on-the-fly via content negotiation
- Works automatically with your existing page templates - no TypoScript configuration needed
- Extracts content from `<main>` element (or `<body>` as fallback)
- Automatic `<link rel="alternate">` tag for Markdown discovery
- Strips navigation, header, footer, and other non-content elements
- Includes page metadata (title, dates, description, categories) as YAML front matter

## How It Works

1. A PSR-15 middleware intercepts requests with `Accept: text/markdown` header or `/ai-bots-love.md` suffix
2. The normal page rendering proceeds (your existing templates, TypoScript, etc.)
3. The middleware checks if the response contains the markdown alternate link tag
4. If present, it extracts `<main>` content (or `<body>` as fallback)
5. The HTML is converted to Markdown using league/html-to-markdown
6. Navigation, header, footer, and other non-content elements are stripped
7. Page metadata is added as YAML front matter
