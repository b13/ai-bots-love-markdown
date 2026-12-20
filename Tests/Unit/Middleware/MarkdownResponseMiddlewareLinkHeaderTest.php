<?php

declare(strict_types=1);

/*
 * This file is part of TYPO3 CMS-based extension "ai_bots_love_markdown" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

namespace B13\AiBotsLoveMarkdown\Tests\Unit\Middleware;

use B13\AiBotsLoveMarkdown\Middleware\MarkdownResponseMiddleware;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use ReflectionClass;
use TYPO3\CMS\Core\Http\Response;
use TYPO3\CMS\Core\Http\Stream;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

/**
 * Tests the HTTP Link header for the Markdown alternate (RFC 8288).
 */
final class MarkdownResponseMiddlewareLinkHeaderTest extends UnitTestCase
{
    private const TAG = '<link rel="alternate" type="text/markdown" href="https://example.com/news/title/ai-bots-love.md" title="Markdown version" />';

    private function addLinkHeader(ResponseInterface $response): ResponseInterface
    {
        $reflection = new ReflectionClass(MarkdownResponseMiddleware::class);
        $middleware = $reflection->newInstanceWithoutConstructor();
        return $reflection->getMethod('addLinkHeader')->invoke($middleware, $response, null);
    }

    private function htmlResponse(string $html, int $status = 200): ResponseInterface
    {
        $body = new Stream('php://temp', 'rw');
        $body->write($html);
        $body->rewind();
        return (new Response($body, $status))->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    #[Test]
    public function addsLinkHeaderWithTheUrlOfTheDiscoveryTag(): void
    {
        $response = $this->addLinkHeader($this->htmlResponse('<html><head>' . self::TAG . '</head><body></body></html>'));

        self::assertSame(
            ['<https://example.com/news/title/ai-bots-love.md>; rel="alternate"; type="text/markdown"'],
            $response->getHeader('Link')
        );
    }

    #[Test]
    public function keepsExistingLinkHeaders(): void
    {
        $response = $this->htmlResponse('<html><head>' . self::TAG . '</head></html>')
            ->withHeader('Link', '</style.css>; rel=preload; as=style');

        $response = $this->addLinkHeader($response);

        self::assertCount(2, $response->getHeader('Link'));
        self::assertSame('</style.css>; rel=preload; as=style', $response->getHeader('Link')[0]);
    }

    #[Test]
    public function decodesHtmlEntitiesInTheUrl(): void
    {
        $tag = '<link rel="alternate" type="text/markdown" href="https://example.com/?id=1&amp;type=2026" />';

        $response = $this->addLinkHeader($this->htmlResponse('<head>' . $tag . '</head>'));

        self::assertSame(
            '<https://example.com/?id=1&type=2026>; rel="alternate"; type="text/markdown"',
            $response->getHeaderLine('Link')
        );
    }

    #[Test]
    public function addsNoHeaderWithoutDiscoveryTag(): void
    {
        $response = $this->addLinkHeader($this->htmlResponse('<html><head></head><body></body></html>'));

        self::assertFalse($response->hasHeader('Link'));
    }

    #[Test]
    public function addsNoHeaderOnNonSuccessResponses(): void
    {
        $response = $this->addLinkHeader($this->htmlResponse('<head>' . self::TAG . '</head>', 404));

        self::assertFalse($response->hasHeader('Link'));
    }

    #[Test]
    public function addsNoHeaderForUrlsWithLineBreaks(): void
    {
        $tag = '<link rel="alternate" type="text/markdown" href="https://example.com/a&#10;Set-Cookie: x" />';

        $response = $this->addLinkHeader($this->htmlResponse('<head>' . $tag . '</head>'));

        self::assertFalse($response->hasHeader('Link'));
    }
}
