<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class TwitterParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'twitter';
    }

    public function getSupportedDomains(): array
    {
        return ['twitter.com', 'x.com', 'www.twitter.com', 'www.x.com', 't.co'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        
        // t.co short links are always valid
        if (preg_match('/^\/[a-zA-Z0-9]+$/', $path)) {
            return true;
        }

        // Regular Twitter/X URLs
        return !empty($path) && $path !== '/';
    }

    public function isProfile(string $url): bool
    {
        if (!$this->isValid($url)) {
            return false;
        }

        $path = $this->extractPath($url);
        
        // Profile: /username (without /status/)
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#/(status|i/web|intent|search|hashtag|compose)#', $path);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        if (preg_match('#^/([^/]+)/?$#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }

        return null;
    }

    public function getPostId(string $url): ?string
    {
        if ($this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        // Extract from /username/status/1234567890
        if (preg_match('#/status/(\d+)#', $path, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function generateFullUrl(string $url): ?string
    {
        if (!$this->isValid($url)) {
            return null;
        }

        $normalized = $this->normalizeUrl($url);
        $parsed = parse_url($normalized);
        $path = $parsed['path'] ?? '';
        
        // Convert t.co to full URL (we can't resolve it, so return as-is)
        if (strpos($parsed['host'] ?? '', 't.co') !== false) {
            return $normalized;
        }

        // Use x.com as the canonical domain
        $host = str_replace(['twitter.com', 'www.twitter.com', 'www.x.com'], 'x.com', $parsed['host'] ?? 'x.com');
        
        return 'https://' . $host . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // Twitter/X uses t.co for shortening, but we can't generate it without API
        // Return the full URL as short URLs require API access
        return $this->generateFullUrl($url);
    }
}

