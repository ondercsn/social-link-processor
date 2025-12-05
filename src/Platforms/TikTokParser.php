<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class TikTokParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'tiktok';
    }

    public function getSupportedDomains(): array
    {
        return ['tiktok.com', 'www.tiktok.com', 'vm.tiktok.com'];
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
        
        // Profile: /@username
        return preg_match('#^/@([^/]+)/?$#', $path) || 
               preg_match('#^/user/@([^/]+)#', $path);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        // Extract from /@username or /user/@username
        if (preg_match('#^/@([^/]+)#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }
        if (preg_match('#^/user/@([^/]+)#', $path, $matches)) {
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
        
        // Extract from /@username/video/1234567890
        if (preg_match('#/video/(\d+)#', $path, $matches)) {
            return $matches[1];
        }

        // Extract from vm.tiktok.com/SHORTCODE
        if (preg_match('#^/([a-zA-Z0-9]+)$#', $path, $matches)) {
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
        
        // Convert vm.tiktok.com to full URL (can't resolve without API)
        if (strpos($parsed['host'] ?? '', 'vm.tiktok.com') !== false) {
            return $normalized;
        }

        return 'https://www.tiktok.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // TikTok uses vm.tiktok.com for shortening, but requires API
        return $this->generateFullUrl($url);
    }
}

