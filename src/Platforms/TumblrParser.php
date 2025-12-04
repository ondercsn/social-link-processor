<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class TumblrParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'tumblr';
    }

    public function getSupportedDomains(): array
    {
        return ['tumblr.com', 'www.tumblr.com'];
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
        
        // Profile: /blog/username or /username
        return preg_match('#^/(?:blog/)?([^/]+)/?$#', $path) && 
               !preg_match('#/(post|tagged)/#', $path);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        if (preg_match('#^/(?:blog/)?([^/]+)/?$#', $path, $matches)) {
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
        
        // Extract from /post/1234567890
        if (preg_match('#/post/(\d+)#', $path, $matches)) {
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
        
        return 'https://www.tumblr.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

