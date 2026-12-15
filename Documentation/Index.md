# AI Bots Love Markdown for TYPO3

AI Bots Love Markdown serves every TYPO3 page as Markdown to AI bots and
crawlers that ask for it, with the page metadata as YAML front matter. It works
with your existing page templates: the page renders as usual, and the extension
converts the main content to Markdown and strips navigation, header, and footer.

## Compatibility

TYPO3 v13.4 LTS and v14, PHP 8.2+.

## Contents

| Chapter | What It Covers |
|---|---|
| [Introduction](Introduction.md) | What the extension does, features, how it works |
| [Installation and Settings](InstallationAndSettings.md) | Installation, site set, site settings, per-page opt-out |
| [Access and Output Format](AccessAndOutput.md) | `Accept` header and URL suffix, YAML front matter, auto-discovery, response headers |
| [Caching and CDNs](CachingAndCdns.md) | `Vary: Accept`, the `cacheable` setting, counting deliveries behind a CDN |
| [Template Markers](TemplateMarkers.md) | The `<main>` element, include and exclude markers, debugging |
| [Events](Events.md) | PSR-14 events, extending the YAML front matter |

## Where to Start

**Setting it up for the first time?** Read
[Installation and Settings](InstallationAndSettings.md), then request a page with
`Accept: text/markdown` as shown in [Access Methods](AccessAndOutput.md#access-methods).

**The Markdown holds too much or too little content?** Read
[Template Markers](TemplateMarkers.md) to mark exactly which regions of your
templates end up in the Markdown.

**Counting Markdown deliveries behind a CDN?** Read
[Caching and CDNs](CachingAndCdns.md). Cached responses never reach TYPO3, so
set `cacheable: false` if every delivery has to be counted.
