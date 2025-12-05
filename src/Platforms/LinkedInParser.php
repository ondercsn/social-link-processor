<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class LinkedInParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'linkedin';
    }

    public function getSupportedDomains(): array
    {
        return ['linkedin.com', 'www.linkedin.com', 'lnkd.in'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        
        // lnkd.in short links are always valid
        if (preg_match('/^\/[a-zA-Z0-9]+$/', $path)) {
            return true;
        }

        return !empty($path) && $path !== '/';
    }

    public function isProfile(string $url): bool
    {
        if (!$this->isValid($url)) {
            return false;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // Check for post paths first
        if (preg_match('#/(feed|posts|activity|recent-activity)/#', $path)) {
            return false;
        }
        
        // Profile: /in/username, /pub/username
        if (preg_match('#^/(?:in|pub)/#', $path)) {
            return true;
        }
        
        // Profile: /profile/view?id=...
        if ($path === '/profile/view' && isset($query['id'])) {
            return true;
        }
        
        return false;
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        // Extract from /in/username or /pub/username
        if (preg_match('#^/(?:in|pub)/([^/?]+)#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }

        // Extract from profile/view?id=username
        $query = $this->extractQuery($url);
        if (isset($query['id'])) {
            return $this->cleanUsername($query['id']);
        }

        return null;
    }

    public function getPostId(string $url): ?string
    {
        if ($this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        // Extract from /feed/update/urn:li:activity:1234567890
        if (preg_match('#/feed/update/([^/?]+)#', $path, $matches)) {
            return $matches[1];
        }

        // Extract from /posts/activity-1234567890
        if (preg_match('#/posts/([^/?]+)#', $path, $matches)) {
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
        
        // lnkd.in links can't be resolved without API, return as-is
        if (strpos($parsed['host'] ?? '', 'lnkd.in') !== false) {
            return $normalized;
        }

        return 'https://www.linkedin.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // LinkedIn uses lnkd.in for shortening, but requires API
        return $this->generateFullUrl($url);
    }
}

