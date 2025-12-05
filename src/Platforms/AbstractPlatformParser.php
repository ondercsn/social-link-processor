<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

abstract class AbstractPlatformParser implements PlatformParserInterface
{
    protected function normalizeUrl(string $url): string
    {
        $url = trim($url);
        
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    protected function extractPath(string $url): string
    {
        $parsed = parse_url($this->normalizeUrl($url));
        return $parsed['path'] ?? '';
    }

    protected function extractQuery(string $url): array
    {
        $parsed = parse_url($this->normalizeUrl($url));
        parse_str($parsed['query'] ?? '', $query);
        return $query;
    }

    protected function matchesDomain(string $url, array $domains): bool
    {
        $parsed = parse_url($this->normalizeUrl($url));
        $host = strtolower($parsed['host'] ?? '');
        $host = preg_replace('/^www\./', '', $host);
        
        foreach ($domains as $domain) {
            if ($host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain) {
                return true;
            }
        }
        
        return false;
    }

    protected function cleanUsername(string $username): string
    {
        return trim($username, '/@');
    }
}

