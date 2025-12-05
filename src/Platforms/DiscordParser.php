<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

class DiscordParser extends AbstractPlatformParser
{
    public function getPlatformName(): string
    {
        return 'discord';
    }

    public function getSupportedDomains(): array
    {
        return ['discord.com', 'www.discord.com', 'discord.gg', 'discordapp.com'];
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
        // Discord doesn't have traditional profiles, only servers/invites
        return false;
    }

    public function getUsername(string $url): ?string
    {
        return null;
    }

    public function getPostId(string $url): ?string
    {
        $path = $this->extractPath($url);
        
        // Extract invite code from /invite/CODE or discord.gg/CODE
        if (preg_match('#/(?:invite/)?([a-zA-Z0-9]+)#', $path, $matches)) {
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
        
        // Convert discord.gg to discord.com/invite
        if (strpos($parsed['host'] ?? '', 'discord.gg') !== false) {
            if (preg_match('#^/([a-zA-Z0-9]+)#', $path, $matches)) {
                return 'https://discord.com/invite/' . $matches[1];
            }
        }

        $host = str_replace(['discordapp.com', 'www.discord.com'], 'discord.com', $parsed['host'] ?? 'discord.com');
        
        return 'https://' . $host . $path;
    }

    public function generateShortUrl(string $url): ?string
    {
        $inviteCode = $this->getPostId($url);
        
        if ($inviteCode) {
            return 'https://discord.gg/' . $inviteCode;
        }

        return $this->generateFullUrl($url);
    }
}

