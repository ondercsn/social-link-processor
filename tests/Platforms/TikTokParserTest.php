<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\TikTokParser;
use PHPUnit\Framework\TestCase;

class TikTokParserTest extends TestCase
{
    private TikTokParser $parser;

    protected function setUp(): void
    {
        $this->parser = new TikTokParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('tiktok', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('tiktok.com', $domains);
        $this->assertContains('vm.tiktok.com', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://tiktok.com/@user'));
        $this->assertTrue($this->parser->isValid('https://www.tiktok.com/@user'));
        $this->assertTrue($this->parser->isValid('https://vm.tiktok.com/ABC123'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://tiktok.com/@user'));
        $this->assertTrue($this->parser->isProfile('https://tiktok.com/user/@user'));
        $this->assertFalse($this->parser->isProfile('https://tiktok.com/@user/video/1234567890'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('user', $this->parser->getUsername('https://tiktok.com/@user'));
        $this->assertEquals('user', $this->parser->getUsername('https://tiktok.com/user/@user'));
        $this->assertNull($this->parser->getUsername('https://tiktok.com/@user/video/1234567890'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('1234567890', $this->parser->getPostId('https://tiktok.com/@user/video/1234567890'));
        $this->assertEquals('ABC123', $this->parser->getPostId('https://vm.tiktok.com/ABC123'));
        $this->assertNull($this->parser->getPostId('https://tiktok.com/@user'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.tiktok.com/@user', $this->parser->generateFullUrl('https://tiktok.com/@user'));
        $this->assertEquals('https://www.tiktok.com/@user', $this->parser->generateFullUrl('https://www.tiktok.com/@user'));
    }
}

