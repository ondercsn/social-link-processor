<?php

namespace Ondercsn\SocialLinkProcessor\Tests;

use Ondercsn\SocialLinkProcessor\SocialMediaLinkProcessor;
use PHPUnit\Framework\TestCase;

class SocialMediaLinkProcessorTest extends TestCase
{
    private SocialMediaLinkProcessor $processor;

    protected function setUp(): void
    {
        $this->processor = new SocialMediaLinkProcessor();
    }

    public function testGetPlatformWithFacebookUrl(): void
    {
        $this->assertEquals('facebook', $this->processor->getPlatform('https://facebook.com/johndoe'));
        $this->assertEquals('facebook', $this->processor->getPlatform('https://www.facebook.com/johndoe'));
        $this->assertEquals('facebook', $this->processor->getPlatform('https://fb.com/johndoe'));
    }

    public function testGetPlatformWithTwitterUrl(): void
    {
        $this->assertEquals('twitter', $this->processor->getPlatform('https://twitter.com/username'));
        $this->assertEquals('twitter', $this->processor->getPlatform('https://x.com/username'));
        $this->assertEquals('twitter', $this->processor->getPlatform('https://t.co/abc123'));
    }

    public function testGetPlatformWithInstagramUrl(): void
    {
        $this->assertEquals('instagram', $this->processor->getPlatform('https://instagram.com/user'));
        $this->assertEquals('instagram', $this->processor->getPlatform('https://www.instagram.com/user'));
        $this->assertEquals('instagram', $this->processor->getPlatform('https://instagr.am/p/ABC123'));
    }

    public function testGetPlatformWithInvalidUrl(): void
    {
        $this->assertNull($this->processor->getPlatform('https://example.com/page'));
        $this->assertNull($this->processor->getPlatform('not-a-url'));
    }

    public function testIsValidWithValidUrls(): void
    {
        $this->assertTrue($this->processor->isValid('https://facebook.com/johndoe'));
        $this->assertTrue($this->processor->isValid('https://twitter.com/username'));
        $this->assertTrue($this->processor->isValid('https://instagram.com/user'));
        $this->assertTrue($this->processor->isValid('youtu.be/VIDEO_ID'));
    }

    public function testIsValidWithInvalidUrls(): void
    {
        $this->assertFalse($this->processor->isValid('https://example.com/page'));
        $this->assertFalse($this->processor->isValid('not-a-url'));
        $this->assertFalse($this->processor->isValid(''));
    }

    public function testIsProfileWithProfileUrls(): void
    {
        $this->assertTrue($this->processor->isProfile('https://facebook.com/johndoe'));
        $this->assertTrue($this->processor->isProfile('https://twitter.com/username'));
        $this->assertTrue($this->processor->isProfile('https://instagram.com/user'));
        $this->assertTrue($this->processor->isProfile('https://youtube.com/@channel'));
    }

    public function testIsProfileWithPostUrls(): void
    {
        $this->assertFalse($this->processor->isProfile('https://twitter.com/username/status/1234567890'));
        $this->assertFalse($this->processor->isProfile('https://instagram.com/p/ABC123'));
        $this->assertFalse($this->processor->isProfile('https://youtube.com/watch?v=VIDEO_ID'));
    }

    public function testIsPostWithPostUrls(): void
    {
        $this->assertTrue($this->processor->isPost('https://twitter.com/username/status/1234567890'));
        $this->assertTrue($this->processor->isPost('https://instagram.com/p/ABC123'));
        $this->assertTrue($this->processor->isPost('https://youtube.com/watch?v=VIDEO_ID'));
    }

    public function testIsPostWithProfileUrls(): void
    {
        $this->assertFalse($this->processor->isPost('https://facebook.com/johndoe'));
        $this->assertFalse($this->processor->isPost('https://twitter.com/username'));
    }

    public function testGetUsername(): void
    {
        $this->assertEquals('johndoe', $this->processor->getUsername('https://facebook.com/johndoe'));
        $this->assertEquals('username', $this->processor->getUsername('https://twitter.com/username'));
        $this->assertEquals('user', $this->processor->getUsername('https://instagram.com/user'));
        $this->assertEquals('channel', $this->processor->getUsername('https://youtube.com/@channel'));
    }

    public function testGetUsernameWithPostUrl(): void
    {
        $this->assertNull($this->processor->getUsername('https://twitter.com/username/status/1234567890'));
        $this->assertNull($this->processor->getUsername('https://instagram.com/p/ABC123'));
    }

    public function testGetPostId(): void
    {
        $this->assertEquals('1234567890', $this->processor->getPostId('https://twitter.com/username/status/1234567890'));
        $this->assertEquals('ABC123', $this->processor->getPostId('https://instagram.com/p/ABC123'));
        $this->assertEquals('VIDEO_ID', $this->processor->getPostId('https://youtube.com/watch?v=VIDEO_ID'));
    }

    public function testGetPostIdWithProfileUrl(): void
    {
        $this->assertNull($this->processor->getPostId('https://facebook.com/johndoe'));
        $this->assertNull($this->processor->getPostId('https://twitter.com/username'));
    }

    public function testGenerateFullUrl(): void
    {
        $this->assertEquals('https://www.facebook.com/johndoe', $this->processor->generateFullUrl('https://fb.com/johndoe'));
        $this->assertEquals('https://x.com/username', $this->processor->generateFullUrl('https://twitter.com/username'));
        $this->assertEquals('https://www.instagram.com/user', $this->processor->generateFullUrl('https://instagr.am/user'));
        $this->assertEquals('https://www.youtube.com/watch?v=VIDEO_ID', $this->processor->generateFullUrl('youtu.be/VIDEO_ID'));
    }

    public function testGenerateShortUrl(): void
    {
        $shortUrl = $this->processor->generateShortUrl('https://www.youtube.com/watch?v=VIDEO_ID');
        $this->assertEquals('https://youtu.be/VIDEO_ID', $shortUrl);
        
        $shortUrl = $this->processor->generateShortUrl('https://www.facebook.com/johndoe');
        $this->assertStringContainsString('fb.com', $shortUrl);
    }

    public function testSanitize(): void
    {
        $url = 'https://facebook.com/johndoe?utm_source=test&fbclid=123&ref=test';
        $sanitized = $this->processor->sanitize($url);
        $this->assertStringNotContainsString('utm_source', $sanitized);
        $this->assertStringNotContainsString('fbclid', $sanitized);
        $this->assertStringNotContainsString('ref=', $sanitized);
    }

    public function testSanitizeWithMissingProtocol(): void
    {
        $sanitized = $this->processor->sanitize('facebook.com/johndoe');
        $this->assertStringStartsWith('https://', $sanitized);
    }

    public function testSanitizeWithTrailingSlash(): void
    {
        $sanitized = $this->processor->sanitize('https://facebook.com/johndoe/');
        $this->assertStringEndsNotWith('/', $sanitized);
    }

    public function testFormat(): void
    {
        $formatted = $this->processor->format('fb.com/johndoe?utm_source=test');
        $this->assertStringStartsWith('https://', $formatted);
        $this->assertStringNotContainsString('utm_source', $formatted);
    }

    public function testGetSupportedPlatforms(): void
    {
        $platforms = $this->processor->getSupportedPlatforms();
        $this->assertIsArray($platforms);
        $this->assertContains('facebook', $platforms);
        $this->assertContains('twitter', $platforms);
        $this->assertContains('instagram', $platforms);
        $this->assertContains('youtube', $platforms);
    }

    public function testUrlWithoutProtocol(): void
    {
        $this->assertEquals('facebook', $this->processor->getPlatform('facebook.com/johndoe'));
        $this->assertTrue($this->processor->isValid('twitter.com/username'));
    }

    public function testUrlWithWwwPrefix(): void
    {
        $this->assertEquals('facebook', $this->processor->getPlatform('www.facebook.com/johndoe'));
        $this->assertEquals('twitter', $this->processor->getPlatform('www.twitter.com/username'));
    }
}

