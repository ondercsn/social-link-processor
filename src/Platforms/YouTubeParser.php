<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class YouTubeParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'youtube';
    }

    public function getSupportedDomains(): array
    {
        return ['youtube.com', 'www.youtube.com', 'youtu.be', 'm.youtube.com', 'youtube-nocookie.com'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // youtu.be links are always valid if they have a path
        if (preg_match('/^\/[a-zA-Z0-9_-]+$/', $path)) {
            return true;
        }

        // Regular YouTube URLs
        return !empty($path) || isset($query['v']) || isset($query['channel']) || isset($query['c']);
    }

    public function isProfile(string $url): bool
    {
        if (!$this->isValid($url)) {
            return false;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // If it has video ID in query or path, it's not a profile
        if (isset($query['v']) || preg_match('#^/(?:watch|embed)/#', $path)) {
            return false;
        }
        
        // youtu.be links are always videos
        if (preg_match('/^\/[a-zA-Z0-9_-]+$/', $path) && strpos($url, 'youtu.be') !== false) {
            return false;
        }
        
        // Channel: /channel/ID, /c/username, /user/username, /@username
        // or ?channel=ID or ?c=username
        return preg_match('#^/(?:channel|c|user)/#', $path) || 
               preg_match('#^/@[^/]+#', $path) ||
               isset($query['channel']) || 
               isset($query['c']) ||
               isset($query['user']);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // Extract from /@username (check this first)
        if (preg_match('#^/@([^/?]+)#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }
        
        // Extract from /channel/ID, /c/username, /user/username
        if (preg_match('#^/(?:channel|c|user)/([^/?]+)#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }

        // Extract from query parameters
        if (isset($query['channel'])) {
            return $this->cleanUsername($query['channel']);
        }
        if (isset($query['c'])) {
            return $this->cleanUsername($query['c']);
        }
        if (isset($query['user'])) {
            return $this->cleanUsername($query['user']);
        }

        return null;
    }

    public function getPostId(string $url): ?string
    {
        if ($this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // Extract from /watch?v=VIDEO_ID
        if (isset($query['v'])) {
            return $query['v'];
        }

        // Extract from youtu.be/VIDEO_ID
        if (preg_match('#^/([a-zA-Z0-9_-]+)$#', $path, $matches)) {
            return $matches[1];
        }

        // Extract from /watch/VIDEO_ID
        if (preg_match('#^/watch/([a-zA-Z0-9_-]+)#', $path, $matches)) {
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
        parse_str($parsed['query'] ?? '', $query);
        
        // Convert youtu.be to full URL
        if (strpos($parsed['host'] ?? '', 'youtu.be') !== false) {
            if (preg_match('#^/([a-zA-Z0-9_-]+)$#', $path, $matches)) {
                return 'https://www.youtube.com/watch?v=' . $matches[1];
            }
        }

        // Convert /watch?v=ID to canonical format
        if (isset($query['v'])) {
            return 'https://www.youtube.com/watch?v=' . $query['v'];
        }

        return 'https://www.youtube.com' . $path . (!empty($query) ? '?' . http_build_query($query) : '');
    }

    public function generateShortUrl(string $url): ?string
    {
        $postId = $this->getPostId($url);
        
        if ($postId) {
            return 'https://youtu.be/' . $postId;
        }

        return $this->generateFullUrl($url);
    }
}

