<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\InstagramParser;
use PHPUnit\Framework\TestCase;

class InstagramParserTest extends TestCase
{
    private InstagramParser $parser;

    protected function setUp(): void
    {
        $this->parser = new InstagramParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('instagram', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('instagram.com', $domains);
        $this->assertContains('instagr.am', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://instagram.com/user'));
        $this->assertTrue($this->parser->isValid('https://www.instagram.com/user'));
        $this->assertTrue($this->parser->isValid('https://instagr.am/p/ABC123'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://instagram.com/user'));
        $this->assertTrue($this->parser->isProfile('https://www.instagram.com/user'));
        $this->assertFalse($this->parser->isProfile('https://instagram.com/p/ABC123'));
        $this->assertFalse($this->parser->isProfile('https://instagram.com/user/reel/ABC123'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('user', $this->parser->getUsername('https://instagram.com/user'));
        $this->assertEquals('username', $this->parser->getUsername('https://www.instagram.com/username'));
        $this->assertNull($this->parser->getUsername('https://instagram.com/p/ABC123'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('ABC123', $this->parser->getPostId('https://instagram.com/p/ABC123'));
        $this->assertEquals('XYZ789', $this->parser->getPostId('https://instagram.com/reel/XYZ789'));
        $this->assertEquals('DEF456', $this->parser->getPostId('https://instagram.com/tv/DEF456'));
        $this->assertNull($this->parser->getPostId('https://instagram.com/user'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.instagram.com/user', $this->parser->generateFullUrl('https://instagram.com/user'));
        $this->assertEquals('https://www.instagram.com/p/ABC123', $this->parser->generateFullUrl('https://instagr.am/p/ABC123'));
    }

    public function testGenerateShortUrl(): void
    {
        $shortUrl = $this->parser->generateShortUrl('https://www.instagram.com/p/ABC123');
        $this->assertStringContainsString('instagr.am', $shortUrl);
    }
}

