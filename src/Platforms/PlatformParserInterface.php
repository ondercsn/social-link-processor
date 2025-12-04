<?php

namespace Ondercsn\SocialLinkProcessor\Platforms;

interface PlatformParserInterface
{
    /**
     * Get the platform name
     */
    public function getPlatformName(): string;

    /**
     * Get supported domains for this platform
     */
    public function getSupportedDomains(): array;

    /**
     * Check if URL is valid for this platform
     */
    public function isValid(string $url): bool;

    /**
     * Check if URL is a profile link
     */
    public function isProfile(string $url): bool;

    /**
     * Get username from URL
     */
    public function getUsername(string $url): ?string;

    /**
     * Get post ID from URL
     */
    public function getPostId(string $url): ?string;

    /**
     * Generate full URL
     */
    public function generateFullUrl(string $url): ?string;

    /**
     * Generate short URL (if supported)
     */
    public function generateShortUrl(string $url): ?string;
}

