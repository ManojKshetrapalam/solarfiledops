<?php

use App\Services\FrontendContentService;

if (!function_exists('frontend_content')) {
    /**
     * Resolve user-facing frontend content with fallback hierarchy.
     */
    function frontend_content(string $key, ?string $fallback = null, ?int $companyId = null): string
    {
        return FrontendContentService::get($key, $fallback, $companyId);
    }
}

if (!function_exists('print_enabled')) {
    /**
     * Check if a print section/element is enabled in CMS print settings.
     */
    function print_enabled(string $templateSlug, string $sectionKey, ?int $companyId = null): bool
    {
        return FrontendContentService::isPrintEnabled($templateSlug, $sectionKey, $companyId);
    }
}

if (!function_exists('app_logo_url')) {
    /**
     * Resolve active logo URL for company or global application.
     */
    function app_logo_url(?int $companyId = null): ?string
    {
        return FrontendContentService::getLogoUrl($companyId);
    }
}
