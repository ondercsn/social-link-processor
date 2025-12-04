<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class TwitchParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'twitch';
    }

    public function getSupportedDomains(): array
    {
        return ['twitch.tv', 'www.twitch.tv'];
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
        
        // Profile: /username (without /videos/, /clips/, etc.)
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#/(videos|clips|collections|directory)/#', $path);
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
        
        // Extract video/clip ID: /videos/123456789 or /clips/CLIP_ID
        if (preg_match('#/(?:videos|clips)/([^/?]+)#', $path, $matches)) {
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
        
        return 'https://www.twitch.tv' . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

