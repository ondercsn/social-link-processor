<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\YouTubeParser;
use PHPUnit\Framework\TestCase;

class YouTubeParserTest extends TestCase
{
    private YouTubeParser $parser;

    protected function setUp(): void
    {
        $this->parser = new YouTubeParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('youtube', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('youtube.com', $domains);
        $this->assertContains('youtu.be', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://youtube.com/watch?v=VIDEO_ID'));
        $this->assertTrue($this->parser->isValid('https://youtu.be/VIDEO_ID'));
        $this->assertTrue($this->parser->isValid('https://youtube.com/@channel'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://youtube.com/@channel'));
        $this->assertTrue($this->parser->isProfile('https://youtube.com/channel/CHANNEL_ID'));
        $this->assertTrue($this->parser->isProfile('https://youtube.com/c/username'));
        $this->assertTrue($this->parser->isProfile('https://youtube.com/user/username'));
        $this->assertFalse($this->parser->isProfile('https://youtube.com/watch?v=VIDEO_ID'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('channel', $this->parser->getUsername('https://youtube.com/@channel'));
        $this->assertEquals('CHANNEL_ID', $this->parser->getUsername('https://youtube.com/channel/CHANNEL_ID'));
        $this->assertEquals('username', $this->parser->getUsername('https://youtube.com/c/username'));
        $this->assertEquals('username', $this->parser->getUsername('https://youtube.com/user/username'));
        $this->assertNull($this->parser->getUsername('https://youtube.com/watch?v=VIDEO_ID'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('VIDEO_ID', $this->parser->getPostId('https://youtube.com/watch?v=VIDEO_ID'));
        $this->assertEquals('VIDEO_ID', $this->parser->getPostId('https://youtu.be/VIDEO_ID'));
        $this->assertEquals('VIDEO_ID', $this->parser->getPostId('https://youtube.com/watch/VIDEO_ID'));
        $this->assertNull($this->parser->getPostId('https://youtube.com/@channel'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.youtube.com/watch?v=VIDEO_ID', $this->parser->generateFullUrl('https://youtu.be/VIDEO_ID'));
        $this->assertEquals('https://www.youtube.com/watch?v=VIDEO_ID', $this->parser->generateFullUrl('https://youtube.com/watch?v=VIDEO_ID'));
        $this->assertEquals('https://www.youtube.com/@channel', $this->parser->generateFullUrl('https://youtube.com/@channel'));
    }

    public function testGenerateShortUrl(): void
    {
        $shortUrl = $this->parser->generateShortUrl('https://www.youtube.com/watch?v=VIDEO_ID');
        $this->assertEquals('https://youtu.be/VIDEO_ID', $shortUrl);
    }
}

