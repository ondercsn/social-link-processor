<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\LinkedInParser;
use PHPUnit\Framework\TestCase;

class LinkedInParserTest extends TestCase
{
    private LinkedInParser $parser;

    protected function setUp(): void
    {
        $this->parser = new LinkedInParser();
    }

    public function testGetPlatformName(): void
    {
        $this->assertEquals('linkedin', $this->parser->getPlatformName());
    }

    public function testGetSupportedDomains(): void
    {
        $domains = $this->parser->getSupportedDomains();
        $this->assertContains('linkedin.com', $domains);
        $this->assertContains('lnkd.in', $domains);
    }

    public function testIsValid(): void
    {
        $this->assertTrue($this->parser->isValid('https://linkedin.com/in/username'));
        $this->assertTrue($this->parser->isValid('https://www.linkedin.com/in/username'));
        $this->assertTrue($this->parser->isValid('https://lnkd.in/abc123'));
        $this->assertFalse($this->parser->isValid('https://example.com/page'));
    }

    public function testIsProfile(): void
    {
        $this->assertTrue($this->parser->isProfile('https://linkedin.com/in/username'));
        $this->assertTrue($this->parser->isProfile('https://linkedin.com/pub/username'));
        $this->assertTrue($this->parser->isProfile('https://linkedin.com/profile/view?id=123'));
        $this->assertFalse($this->parser->isProfile('https://linkedin.com/feed/update/urn:li:activity:123'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('username', $this->parser->getUsername('https://linkedin.com/in/username'));
        $this->assertEquals('username', $this->parser->getUsername('https://linkedin.com/pub/username'));
        $this->assertEquals('123', $this->parser->getUsername('https://linkedin.com/profile/view?id=123'));
        $this->assertNull($this->parser->getUsername('https://linkedin.com/feed/update/urn:li:activity:123'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('urn:li:activity:123', $this->parser->getPostId('https://linkedin.com/feed/update/urn:li:activity:123'));
        $this->assertEquals('activity-456', $this->parser->getPostId('https://linkedin.com/posts/activity-456'));
        $this->assertNull($this->parser->getPostId('https://linkedin.com/in/username'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.linkedin.com/in/username', $this->parser->generateFullUrl('https://linkedin.com/in/username'));
        $this->assertEquals('https://www.linkedin.com/in/username', $this->parser->generateFullUrl('https://www.linkedin.com/in/username'));
    }
}

