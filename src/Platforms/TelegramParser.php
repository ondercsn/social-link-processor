<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class TelegramParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'telegram';
    }

    public function getSupportedDomains(): array
    {
        return ['telegram.org', 'www.telegram.org', 't.me', 'telegram.me'];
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
        
        // Profile: /username (without /s/ or /c/)
        return preg_match('#^/([^/]+)/?$#', $path) && 
               !preg_match('#^/(s|c)/#', $path);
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
        
        // Extract from /s/channel/123 or /c/channel/123
        if (preg_match('#/(?:s|c)/[^/]+/(\d+)#', $path, $matches)) {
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
        
        // Use t.me as canonical domain
        $host = str_replace(['telegram.org', 'telegram.me', 'www.telegram.org'], 't.me', $parsed['host'] ?? 't.me');
        
        return 'https://' . $host . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

