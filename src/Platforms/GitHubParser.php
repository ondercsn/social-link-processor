<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class GitHubParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'github';
    }

    public function getSupportedDomains(): array
    {
        return ['github.com', 'www.github.com'];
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
        
        // Profile: /username (without /repo, /issues, /pull, etc.)
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#/(issues|pull|commit|tree|blob|releases|wiki|settings|projects|pulls|actions)/#', $path);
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
        
        // Extract issue/PR number: /username/repo/issues/123 or /pull/123
        if (preg_match('#/(?:issues|pull)/(\d+)#', $path, $matches)) {
            return $matches[1];
        }

        // Extract commit hash: /commit/abc123...
        if (preg_match('#/commit/([a-f0-9]+)#', $path, $matches)) {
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
        
        return 'https://github.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

