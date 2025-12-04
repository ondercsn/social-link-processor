<?php

namespace Ondercsn\SocialLinkProcessor\Tests\Platforms;

use Ondercsn\SocialLinkProcessor\Platforms\AbstractPlatformParser;
use PHPUnit\Framework\TestCase;

class AbstractPlatformParserTest extends TestCase
{
    public function testNormalizeUrlAddsProtocol(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('normalizeUrl');
        $method->setAccessible(true);

        $result = $method->invoke($parser, 'example.com/page');
        $this->assertStringStartsWith('https://', $result);
    }

    public function testNormalizeUrlKeepsExistingProtocol(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('normalizeUrl');
        $method->setAccessible(true);

        $result = $method->invoke($parser, 'https://example.com/page');
        $this->assertEquals('https://example.com/page', $result);
    }

    public function testExtractPath(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('extractPath');
        $method->setAccessible(true);

        $result = $method->invoke($parser, 'https://example.com/path/to/page');
        $this->assertEquals('/path/to/page', $result);
    }

    public function testExtractQuery(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('extractQuery');
        $method->setAccessible(true);

        $result = $method->invoke($parser, 'https://example.com/page?key=value&other=test');
        $this->assertArrayHasKey('key', $result);
        $this->assertEquals('value', $result['key']);
        $this->assertEquals('test', $result['other']);
    }

    public function testMatchesDomain(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('matchesDomain');
        $method->setAccessible(true);

        $this->assertTrue($method->invoke($parser, 'https://example.com/page', ['example.com']));
        $this->assertTrue($method->invoke($parser, 'https://www.example.com/page', ['example.com']));
        $this->assertFalse($method->invoke($parser, 'https://other.com/page', ['example.com']));
    }

    public function testCleanUsername(): void
    {
        $parser = $this->getMockForAbstractClass(AbstractPlatformParser::class);
        $reflection = new \ReflectionClass($parser);
        $method = $reflection->getMethod('cleanUsername');
        $method->setAccessible(true);

        $this->assertEquals('username', $method->invoke($parser, '@username'));
        $this->assertEquals('username', $method->invoke($parser, '/username'));
        $this->assertEquals('username', $method->invoke($parser, '@username/'));
    }
}

