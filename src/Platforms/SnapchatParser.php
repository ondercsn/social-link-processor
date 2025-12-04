<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class SnapchatParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'snapchat';
    }

    public function getSupportedDomains(): array
    {
        return ['snapchat.com', 'www.snapchat.com', 'snapchat.com/add'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        return preg_match('#^/(?:add|discover)/#', $path) || preg_match('#^/([^/]+)/?$#', $path);
    }

    public function isProfile(string $url): bool
    {
        if (!$this->isValid($url)) {
            return false;
        }

        $path = $this->extractPath($url);
        
        // Profile: /add/username or /username
        return preg_match('#^/(?:add/)?([^/]+)/?$#', $path);
    }

    public function getUsername(string $url): ?string
    {
        if (!$this->isProfile($url)) {
            return null;
        }

        $path = $this->extractPath($url);
        
        if (preg_match('#^/(?:add/)?([^/]+)/?$#', $path, $matches)) {
            return $this->cleanUsername($matches[1]);
        }

        return null;
    }

    public function getPostId(string $url): ?string
    {
        // Snapchat doesn't have traditional post IDs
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
        
        return 'https://www.snapchat.com' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

