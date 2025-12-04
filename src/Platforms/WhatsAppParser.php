<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class WhatsAppParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'whatsapp';
    }

    public function getSupportedDomains(): array
    {
        return ['whatsapp.com', 'www.whatsapp.com', 'wa.me', 'api.whatsapp.com'];
    }

    public function isValid(string $url): bool
    {
        if (!$this->matchesDomain($url, $this->getSupportedDomains())) {
            return false;
        }

        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        return !empty($path) || isset($query['phone']) || isset($query['text']);
    }

    public function isProfile(string $url): bool
    {
        // WhatsApp links are typically chat links, not profiles
        return false;
    }

    public function getUsername(string $url): ?string
    {
        $path = $this->extractPath($url);
        $query = $this->extractQuery($url);
        
        // Extract phone number from /PHONE_NUMBER or ?phone=PHONE_NUMBER
        if (preg_match('#^/(\d+)#', $path, $matches)) {
            return $matches[1];
        }
        
        if (isset($query['phone'])) {
            return $query['phone'];
        }

        return null;
    }

    public function getPostId(string $url): ?string
    {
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
        
        // Convert to wa.me format
        if (isset($query['phone'])) {
            $phone = $query['phone'];
            $text = isset($query['text']) ? '?text=' . urlencode($query['text']) : '';
            return 'https://wa.me/' . $phone . $text;
        }
        
        if (!empty($path) && preg_match('#^/(\d+)#', $path)) {
            return 'https://wa.me' . $path;
        }

        return 'https://wa.me' . $path . (!empty($query) ? '?' . http_build_query($query) : '');
    }

    public function generateShortUrl(string $url): ?string
    {
        return $this->generateFullUrl($url);
    }
}

