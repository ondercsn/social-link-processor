<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class RedditParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'reddit';
    }

    public function getSupportedDomains(): array
    {
        return ['reddit.com', 'www.reddit.com', 'redd.it'];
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
        
        // Profile: /user/username or /u/username
        return preg_match('#^/(?:user|u)/([^/]+)/?$#', $path);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        if (preg_match('#^/(?:user|u)/([^/]+)/?$#', $path, $matches)) {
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
        
        // Extract from /r/subreddit/comments/POST_ID/...
        if (preg_match('#/comments/([^/?/]+)#', $path, $matches)) {
            return $matches[1];
        }

        // Extract from redd.it/SHORTCODE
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
        
        // redd.it links can't be resolved without API
        if (strpos($parsed['host'] ?? '', 'redd.it') !== false) {
            return $normalized;
        }

        return 'https://www.reddit.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        // Reddit uses redd.it for shortening, but requires API
        return $this->generateFullUrl($url);
    }
}

