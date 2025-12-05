<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class PinterestParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'pinterest';
    }

    public function getSupportedDomains(): array
    {
        return ['pinterest.com', 'www.pinterest.com', 'pin.it'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        return !empty($path) && $path !== '/';
    }

    public function isProfile(string $url): bool
    {
        if (!$this->isValid($url)) {
            return false;
        }

        $path = $this->extractPath($url);
        
        // Profile: /username
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#/(pin|board)/#', $path);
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
        
        // Extract from /pin/1234567890 or /username/board-name/pin/1234567890
        if (preg_match('#/pin/(\d+)#', $path, $matches)) {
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
        
        // pin.it links can't be resolved without API
        if (strpos($parsed['host'] ?? '', 'pin.it') !== false) {
            return $normalized;
        }

        return 'https://www.pinterest.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // Pinterest uses pin.it for shortening, but requires API
        return $this->generateFullUrl($url);
    }
}

