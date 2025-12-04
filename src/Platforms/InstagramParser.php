<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class InstagramParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'instagram';
    }

    public function getSupportedDomains(): array
    {
        return ['instagram.com', 'www.instagram.com', 'instagr.am'];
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
        
        // Profile: /username (without /p/, /reel/, /tv/, /stories/)
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#/(p|reel|tv|stories|explore|accounts|direct)/#', $path);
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
        
        // Extract from /p/SHORTCODE/, /reel/SHORTCODE/, /tv/SHORTCODE/
        if (preg_match('#/(?:p|reel|tv)/([^/?]+)#', $path, $matches)) {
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
        $host = strtolower($parsed['host'] ?? 'www.instagram.com');
        
        // Remove www. prefix if present
        $host = preg_replace('/^www\./', '', $host);
        
        // Convert instagr.am to instagram.com
        if ($host === 'instagr.am') {
            $host = 'instagram.com';
        }
        
        // Ensure it's instagram.com (not something else)
        if ($host !== 'instagram.com') {
            $host = 'instagram.com';
        }
        
        return 'https://www.' . $host . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // Instagram uses instagr.am for short URLs
        $fullUrl = $this->generateFullUrl($url);
        
        if (!$fullUrl) {
            return null;
        }

        return str_replace('www.instagram.com', 'instagr.am', $fullUrl);
    }
}

