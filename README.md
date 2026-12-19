# AI Bots Love Markdown—Serve TYPO3 Pages as Markdown for AI Crawlers

> 📖 **Full documentation:** [b13.com/typo3-extensions/ai-bots-love-markdown/documentation](https://b13.com/typo3-extensions/ai-bots-love-markdown/documentation?utm_source=readme&utm_medium=referral&utm_campaign=ai-bots-love-markdown)

This TYPO3 extension provides an alternative Markdown representation
of your pages for AI bots and crawlers.

This makes content accessible not just for humans and screen readers,
but also for AI systems that consume and process web content.

## Compatibility

TYPO3 v13.4 LTS and v14, PHP 8.2+.

## Installation

This extension requires Composer: it depends on `league/html-to-markdown`,
which the TER package does not include.

```bash
composer req b13/ai-bots-love-markdown
```

After installation, add the site set to your site configuration:

```yaml
dependencies:
  - b13/ai-bots-love-markdown
```

## Documentation

Read it [on b13.com](https://b13.com/typo3-extensions/ai-bots-love-markdown/documentation?utm_source=readme&utm_medium=referral&utm_campaign=ai-bots-love-markdown),
or start at [Documentation/Index.md](Documentation/Index.md) in this repository.

| Chapter | What It Covers |
|---|---|
| [Introduction](Documentation/Introduction.md) | Features, how it works |
| [Installation and Settings](Documentation/InstallationAndSettings.md) | Site set, site settings, per-page opt-out |
| [Access and Output Format](Documentation/AccessAndOutput.md) | Access methods, YAML front matter, auto-discovery |
| [Caching and CDNs](Documentation/CachingAndCdns.md) | `Vary: Accept`, the `cacheable` setting |
| [Template Markers](Documentation/TemplateMarkers.md) | Include and exclude markers in your templates |
| [Events](Documentation/Events.md) | PSR-14 events, extending the YAML front matter |

## License

The extension is licensed under GPL v2+, same as the TYPO3 Core.

## Credits

AI Bots Love Markdown was created by Benni Mack and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=ai-bots-love-markdown), Stuttgart, Germany.

It enables AI systems to better consume website content. As AI crawlers become increasingly
important for content discovery and processing, providing a clean Markdown representation
helps ensure your content is accurately understood and indexed by AI systems.

Huge credits to Dries Buytaert's inspiration on this topic:
- [The Third Audience](https://dri.es/the-third-audience)
- [RSS Auto-Discovery](https://dri.es/rss-auto-discovery)

[Find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=ai-bots-love-markdown)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.
