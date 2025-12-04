<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class FacebookParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'facebook';
    }

    public function getSupportedDomains(): array
    {
        return ['facebook.com', 'fb.com', 'm.facebook.com', 'www.facebook.com', 'www.fb.com'];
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
        
        // Check if it's a post link first - check for post-related paths
        if (preg_match('#/(?:posts|photos|videos|watch|events|groups)/#', $path) || 
            preg_match('#^/permalink/#', $path)) {
            return false;
        }

        // Check for story_fbid query parameter (indicates a post)
        $query = $this->extractQuery($url);
        if (isset($query['story_fbid'])) {
            return false;
        }
        
        // Profile patterns: /username, /profile.php?id=123, /people/username
        // Exclude post-related paths
        if (preg_match('#^/(?:people|pages)/([^/?]+)#', $path)) {
            return true;
        }
        
        // Check for profile.php with id parameter
        if ($path === '/profile.php' && isset($query['id'])) {
            return true;
        }
        
        // Simple username pattern (not profile.php and not a post path)
        if (preg_match('#^/([^/?]+)$#', $path, $matches) && $matches[1] !== 'profile.php') {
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
        $query = $this->extractQuery($url);
        
        // Extract from profile.php?id=username first (before checking path)
        if ($path === '/profile.php') {
            if (isset($query['id'])) {
                return $this->cleanUsername($query['id']);
            }
            return null; // profile.php without id parameter is invalid
        }

        // Extract from /people/username or /pages/username
        if (preg_match('#^/(people|pages)/([^/?]+)#', $path, $matches)) {
            return $this->cleanUsername($matches[2]);
        }

        // Extract from /username (simple profile)
        if (preg_match('#^/([^/?]+)$#', $path, $matches)) {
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
        
        // Extract post ID from /permalink/123 (check this first as it's a standalone path)
        if (preg_match('#^/permalink/([^/?]+)#', $path, $matches)) {
            return $matches[1];
        }
        
        // Extract post ID from /username/posts/123
        if (preg_match('#/posts/([^/?]+)#', $path, $matches)) {
            return $matches[1];
        }

        // Extract from query parameter
        $query = $this->extractQuery($url);
        if (isset($query['story_fbid'])) {
            return $query['story_fbid'];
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
        
        // Remove query parameters for cleaner URL
        return 'https://www.facebook.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // Facebook doesn't have official short URLs, but fb.com can be used
        $fullUrl = $this->generateFullUrl($url);
        
        if (!$fullUrl) {
            return null;
        }

        return str_replace('www.facebook.com', 'fb.com', $fullUrl);
    }
}

