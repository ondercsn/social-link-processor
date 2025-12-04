<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\TwitterParser;
use PHPUnit\Framework\TestCase;

class TwitterParserTest extends TestCase
{
    private TwitterParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TwitterParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('twitter', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('twitter.com', $domains);
        $this->assertContains('x.com', $domains);
        $this->assertContains('t.co', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://twitter.com/username'));
        $this->assertTrue($this->parser->isValid('https://x.com/username'));
        $this->assertTrue($this->parser->isValid('https://t.co/abc123'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://twitter.com/username'));
        $this->assertTrue($this->parser->isProfile('https://x.com/username'));
        $this->assertFalse($this->parser->isProfile('https://twitter.com/username/status/1234567890'));
        $this->assertFalse($this->parser->isProfile('https://twitter.com/intent/tweet'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('username', $this->parser->getUsername('https://twitter.com/username'));
        $this->assertEquals('username', $this->parser->getUsername('https://x.com/username'));
        $this->assertNull($this->parser->getUsername('https://twitter.com/username/status/1234567890'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('1234567890', $this->parser->getPostId('https://twitter.com/username/status/1234567890'));
        $this->assertEquals('9876543210', $this->parser->getPostId('https://x.com/username/status/9876543210'));
        $this->assertNull($this->parser->getPostId('https://twitter.com/username'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://x.com/username', $this->parser->generateFullUrl('https://twitter.com/username'));
        $this->assertEquals('https://x.com/username', $this->parser->generateFullUrl('https://www.twitter.com/username'));
        $this->assertEquals('https://x.com/username/status/1234567890', $this->parser->generateFullUrl('https://twitter.com/username/status/1234567890'));
    }
}

