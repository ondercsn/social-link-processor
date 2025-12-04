<?php

namespace Ondercsn\SocialLinkProcessor;

use Ondercsn\SocialLinkProcessor\Platforms\PlatformParserInterface;
use Ondercsn\SocialLinkProcessor\Platforms\FacebookParser;
use Ondercsn\SocialLinkProcessor\Platforms\TwitterParser;
use Ondercsn\SocialLinkProcessor\Platforms\InstagramParser;
use Ondercsn\SocialLinkProcessor\Platforms\LinkedInParser;
use Ondercsn\SocialLinkProcessor\Platforms\YouTubeParser;
use Ondercsn\SocialLinkProcessor\Platforms\TikTokParser;
use Ondercsn\SocialLinkProcessor\Platforms\PinterestParser;
use Ondercsn\SocialLinkProcessor\Platforms\SnapchatParser;
use Ondercsn\SocialLinkProcessor\Platforms\RedditParser;
use Ondercsn\SocialLinkProcessor\Platforms\GitHubParser;
use Ondercsn\SocialLinkProcessor\Platforms\TumblrParser;
use Ondercsn\SocialLinkProcessor\Platforms\DiscordParser;
use Ondercsn\SocialLinkProcessor\Platforms\TelegramParser;
use Ondercsn\SocialLinkProcessor\Platforms\WhatsAppParser;
use Ondercsn\SocialLinkProcessor\Platforms\VimeoParser;
use Ondercsn\SocialLinkProcessor\Platforms\TwitchParser;
use Ondercsn\SocialLinkProcessor\Platforms\MediumParser;
use Ondercsn\SocialLinkProcessor\Platforms\BehanceParser;
use Ondercsn\SocialLinkProcessor\Platforms\DribbbleParser;

class SocialMediaLinkProcessor
{
    private array $parsers = [];
    private array $platformMap = [];

    public function __construct()
    {
        $this->initializeParsers();
    }

    private function initializeParsers(): void
    {
        $parsers = [
            new FacebookParser(),
            new TwitterParser(),
            new InstagramParser(),
            new LinkedInParser(),
            new YouTubeParser(),
            new TikTokParser(),
            new PinterestParser(),
            new SnapchatParser(),
            new RedditParser(),
            new GitHubParser(),
            new TumblrParser(),
            new DiscordParser(),
            new TelegramParser(),
            new WhatsAppParser(),
            new VimeoParser(),
            new TwitchParser(),
            new MediumParser(),
            new BehanceParser(),
            new DribbbleParser(),
        ];

        foreach ($parsers as $parser) {
            $platform = $parser->getPlatformName();
            $this->parsers[$platform] = $parser;
            
            foreach ($parser->getSupportedDomains() as $domain) {
                $this->platformMap[$domain] = $platform;
            }
        }
    }

    /**
     * Get the social media platform name from a URL
     */
    public function getPlatform(string $url): ?string
    {
        $url = $this->normalizeUrl($url);
        $domain = $this->extractDomain($url);
        
        return $this->platformMap[$domain] ?? null;
    }

    /**
     * Check if the URL is a valid social media link
     */
    public function isValid(string $url): bool
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return false;
        }

        $parser = $this->parsers[$platform];
        return $parser->isValid($url);
    }

    /**
     * Check if the URL is a profile link or post link
     */
    public function isProfile(string $url): bool
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return false;
        }

        $parser = $this->parsers[$platform];
        return $parser->isProfile($url);
    }

    /**
     * Check if the URL is a post link
     */
    public function isPost(string $url): bool
    {
        return !$this->isProfile($url) && $this->isValid($url);
    }

    /**
     * Get username/profile name from URL
     */
    public function getUsername(string $url): ?string
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return null;
        }

        $parser = $this->parsers[$platform];
        return $parser->getUsername($url);
    }

    /**
     * Get post ID from URL
     */
    public function getPostId(string $url): ?string
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return null;
        }

        $parser = $this->parsers[$platform];
        return $parser->getPostId($url);
    }

    /**
     * Generate full URL from a shortened or partial URL
     */
    public function generateFullUrl(string $url): ?string
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return null;
        }

        $parser = $this->parsers[$platform];
        return $parser->generateFullUrl($url);
    }

    /**
     * Generate short URL (if supported by platform)
     */
    public function generateShortUrl(string $url): ?string
    {
        $platform = $this->getPlatform($url);
        
        if (!$platform) {
            return null;
        }

        $parser = $this->parsers[$platform];
        return $parser->generateShortUrl($url);
    }

    /**
     * Sanitize and format the URL
     */
    public function sanitize(string $url): ?string
    {
        $url = trim($url);
        
        if (empty($url)) {
            return null;
        }

        // Remove common prefixes if not present
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        // Remove trailing slashes
        $url = rtrim($url, '/');

        // Remove query parameters that might interfere
        $url = preg_replace('/[?&]utm_[^&]*/i', '', $url);
        $url = preg_replace('/[?&]ref=[^&]*/i', '', $url);
        $url = preg_replace('/[?&]fbclid=[^&]*/i', '', $url);
        $url = preg_replace('/[?&]igshid=[^&]*/i', '', $url);
        
        // Clean up multiple question marks or ampersands
        $url = preg_replace('/[?&]+/', '?', $url);
        $url = rtrim($url, '?&');

        return $url;
    }

    /**
     * Format URL to a standard format
     */
    public function format(string $url): ?string
    {
        $sanitized = $this->sanitize($url);
        
        if (!$sanitized) {
            return null;
        }

        return $this->generateFullUrl($sanitized);
    }

    /**
     * Get all supported platforms
     */
    public function getSupportedPlatforms(): array
    {
        return array_keys($this->parsers);
    }

    /**
     * Extract domain from URL
     */
    private function extractDomain(string $url): string
    {
        $parsed = parse_url($url);
        
        if (!isset($parsed['host'])) {
            return '';
        }

        $host = strtolower($parsed['host']);
        
        // Remove www. prefix
        $host = preg_replace('/^www\./', '', $host);
        
        return $host;
    }

    /**
     * Normalize URL for processing
     */
    private function normalizeUrl(string $url): string
    {
        $url = trim($url);
        
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return strtolower($url);
    }
}

