<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\FacebookParser;
use PHPUnit\Framework\TestCase;

class FacebookParserTest extends TestCase
{
    private FacebookParser $parser;

    protected function setUp(): void
    {
        $this->parser = new FacebookParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('facebook', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('facebook.com', $domains);
        $this->assertContains('fb.com', $domains);
        $this->assertContains('m.facebook.com', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://facebook.com/johndoe'));
        $this->assertTrue($this->parser->isValid('https://fb.com/johndoe'));
        $this->assertTrue($this->parser->isValid('https://www.facebook.com/johndoe'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
        $this->assertFalse($this->parser->isValid('https://facebook.com/'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://facebook.com/johndoe'));
        $this->assertTrue($this->parser->isProfile('https://facebook.com/profile.php?id=123'));
        $this->assertTrue($this->parser->isProfile('https://facebook.com/people/johndoe'));
        $this->assertFalse($this->parser->isProfile('https://facebook.com/johndoe/posts/123'));
        $this->assertFalse($this->parser->isProfile('https://facebook.com/johndoe/photos/123'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('johndoe', $this->parser->getUsername('https://facebook.com/johndoe'));
        $this->assertEquals('johndoe', $this->parser->getUsername('https://facebook.com/people/johndoe'));
        $this->assertEquals('123', $this->parser->getUsername('https://facebook.com/profile.php?id=123'));
        $this->assertNull($this->parser->getUsername('https://facebook.com/johndoe/posts/123'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('123', $this->parser->getPostId('https://facebook.com/johndoe/posts/123'));
        $this->assertEquals('456', $this->parser->getPostId('https://facebook.com/permalink/456'));
        $this->assertEquals('789', $this->parser->getPostId('https://facebook.com/page?story_fbid=789'));
        $this->assertNull($this->parser->getPostId('https://facebook.com/johndoe'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.facebook.com/johndoe', $this->parser->generateFullUrl('https://facebook.com/johndoe'));
        $this->assertEquals('https://www.facebook.com/johndoe', $this->parser->generateFullUrl('https://fb.com/johndoe'));
        $this->assertEquals('https://www.facebook.com/johndoe/posts/123', $this->parser->generateFullUrl('https://facebook.com/johndoe/posts/123'));
    }

    public function testGenerateShortUrl(): void
    {
        $shortUrl = $this->parser->generateShortUrl('https://www.facebook.com/johndoe');
        $this->assertStringContainsString('fb.com', $shortUrl);
    }
}

