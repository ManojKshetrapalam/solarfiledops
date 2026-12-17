<?php

namespace App\Services;

use App\Models\FrontendContent;
use App\Models\FrontendContentHistory;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class FrontendContentService
{
    public const CATEGORIES = [
        'branding' => 'Application Branding',
        'dashboard' => 'Dashboard',
        'navigation' => 'Navigation and Menus',
        'modules' => 'Module Names',
        'headings' => 'Page Headings',
        'form_labels' => 'Form Labels',
        'form_placeholders' => 'Form Placeholders',
        'form_sections' => 'Form Titles & Sections',
        'buttons' => 'Buttons and Actions',
        'notifications' => 'Notifications and Messages',
        'reports_print' => 'PDF and Printable Reports',
        'auth_screens' => 'Login and Authentication Screens',
        'mobile_labels' => 'Mobile Interface Labels',
    ];

    public const PRINT_SECTIONS = [
        'global' => [
            'label' => 'Global Print Elements',
            'sections' => [
                'logo' => 'Company / Application Logo',
                'job_number' => 'Job / Report Number',
                'header_contact' => 'Company Address, Phone & Email',
                'customer_details' => 'Customer & Site Information Box',
                'photos' => 'Uploaded Site Photos',
                'signatures' => 'Engineer, Client & Admin Signatures',
                'footer' => 'Report Footer & Timestamp',
            ],
        ],
        'service_report' => [
            'label' => 'Standard Service / Maintenance Report',
            'sections' => [
                'system_details' => 'System Details',
                'module_inspection' => 'Module Inspection',
                'structure_inspection' => 'Structure Inspection',
                'pcu_inspection' => 'PCU / Inverter Inspection',
                'battery_inspection' => 'Battery Inspection',
                'complaint_details' => 'Complaint / Observation Details',
                'remarks' => 'Remarks & Recommendations',
            ],
        ],
        'installation_structure' => [
            'label' => 'Installation: Structure & Module Mounting',
            'sections' => [
                'site_structure' => 'Site & Structure Specifications',
                'module_mounting' => 'Module Mounting & Alignment',
                'wind_safety' => 'Wind Safety & Fastening Checklist',
                'remarks' => 'Structure Remarks & Sign-off',
            ],
        ],
        'installation_electrical' => [
            'label' => 'Installation: Electrical & Cabling',
            'sections' => [
                'earthing_pits' => 'Earthing Pits & Lightning Arrestor',
                'dc_cabling' => 'DC Cabling & String Wiring',
                'ac_cabling' => 'AC Cabling & Distribution',
                'protection_devices' => 'AJB, DCDB & ACDB Protection',
                'remarks' => 'Electrical Remarks & Sign-off',
            ],
        ],
        'installation_commissioning' => [
            'label' => 'Installation: Inverter (PCU) & Commissioning',
            'sections' => [
                'inverter_setup' => 'Inverter / PCU Configuration',
                'battery_commissioning' => 'Battery Bank Commissioning',
                'testing_results' => 'Pre-Commissioning & Load Testing',
                'handover_remarks' => 'Commissioning Remarks & Handover',
            ],
        ],
        'site_inspection' => [
            'label' => 'Site Inspection Feasibility Survey',
            'sections' => [
                'contact_directory' => 'Site Contact Directory',
                'eb_meters' => 'EB Sanction & Meter Details',
                'load_calculation' => 'Day / Night Load & Conduit Sizing',
                'rooftop_logistics' => 'Rooftop & Lifting Logistics',
                'remarks' => 'Surveyor Remarks',
            ],
        ],
        'complaint_attending' => [
            'label' => 'Complaint Attending Sheet',
            'sections' => [
                'complaint_intake' => 'Complaint Intake & Fault Details',
                'action_taken' => '5-Point Action Record',
                'spares_replaced' => 'Spares / Components Replaced',
                'health_check' => '9-Point Post-Attending Health Check',
                'handover' => 'Client Handover & Remarks',
            ],
        ],
        'daily_work_report' => [
            'label' => 'Daily Work Report Timesheet',
            'sections' => [
                'shift_details' => 'Shift & Personnel Details',
                'hourly_log' => 'Hourly Activity Log',
                'meals_conveyance' => 'Meal Allowances & Conveyance Claim',
                'remarks' => 'Daily Summary Remarks',
            ],
        ],
        'customer_feedback' => [
            'label' => 'Customer Feedback & Satisfaction Survey',
            'sections' => [
                'rating_matrix' => 'Service & Quality Rating Matrix',
                'customer_comments' => 'Customer Comments & Suggestions',
            ],
        ],
    ];

    /**
     * Resolve frontend content with multi-tier fallback:
     * 1. Company Published (or Draft in preview)
     * 2. Global Published (or Draft in preview)
     * 3. Database Default
     * 4. Hardcoded Code Fallback
     */
    public static function get(string $key, ?string $fallback = null, ?int $companyId = null): string
    {
        // 1. Resolve effective company context if not explicitly provided
        if ($companyId === null && auth()->check()) {
            $user = auth()->user();
            $companyId = $user->company_id ?? $user->primary_company?->id;
        }

        // 2. Determine if preview mode is active for this session
        $isPreview = false;
        if (auth()->check() && auth()->user()->canManageContent() && session('frontend_content_preview_mode', false)) {
            $isPreview = true;
        }

        // 3. Retrieve dictionary (draft-merged in preview, strictly published otherwise)
        $dict = self::getDictionary($companyId, $isPreview);

        if (array_key_exists($key, $dict) && $dict[$key] !== null && $dict[$key] !== '') {
            return (string) $dict[$key];
        }

        return $fallback ?? $key;
    }

    /**
     * Get compiled dictionary for the specified company scope.
     * Always merges global defaults with company-specific overrides.
     */
    public static function getDictionary(?int $companyId = null, bool $allowPreview = false): array
    {
        // Global published dictionary is cached
        $global = Cache::rememberForever('frontend_content_dict_global', function () {
            return self::buildPublishedDictionary(null);
        });

        // Company published dictionary is cached
        $company = [];
        if ($companyId !== null) {
            $company = Cache::rememberForever('frontend_content_dict_company_' . $companyId, function () use ($companyId) {
                return self::buildPublishedDictionary($companyId);
            });
        }

        $merged = array_merge($global, $company);

        // If in authorized preview session, overlay drafts in-memory without caching
        if ($allowPreview) {
            $draftOverlays = self::buildDraftOverlays($companyId);
            $merged = array_merge($merged, $draftOverlays);
        }

        return $merged;
    }

    /**
     * Build published dictionary from database.
     */
    protected static function buildPublishedDictionary(?int $companyId): array
    {
        $query = FrontendContent::query();

        if ($companyId === null) {
            $query->whereNull('company_id');
        } else {
            $query->where('company_id', $companyId);
        }

        return $query->get()->mapWithKeys(function (FrontendContent $item) {
            $value = $item->published_value ?? $item->default_value;
            return [$item->key => $value];
        })->toArray();
    }

    /**
     * Build draft overlay for preview sessions (never cached).
     */
    protected static function buildDraftOverlays(?int $companyId): array
    {
        // 1. Global drafts
        $globalDrafts = FrontendContent::whereNull('company_id')
            ->whereNotNull('custom_value')
            ->pluck('custom_value', 'key')
            ->toArray();

        // 2. Company drafts
        $companyDrafts = [];
        if ($companyId !== null) {
            $companyDrafts = FrontendContent::where('company_id', $companyId)
                ->whereNotNull('custom_value')
                ->pluck('custom_value', 'key')
                ->toArray();
        }

        return array_merge($globalDrafts, $companyDrafts);
    }

    /**
     * Save draft customized content.
     */
    public static function saveDraft(int $id, string $customValue, int $userId): FrontendContent
    {
        return DB::transaction(function () use ($id, $customValue, $userId) {
            $content = FrontendContent::findOrFail($id);
            $oldValue = $content->custom_value ?? $content->published_value ?? $content->default_value;

            $content->update([
                'custom_value' => trim($customValue),
                'last_modified_by' => $userId,
            ]);

            FrontendContentHistory::create([
                'frontend_content_id' => $content->id,
                'action' => 'draft_saved',
                'old_value' => $oldValue,
                'new_value' => trim($customValue),
                'user_id' => $userId,
            ]);

            return $content;
        });
    }

    /**
     * Publish a single content item.
     */
    public static function publish(int $id, int $userId): FrontendContent
    {
        return DB::transaction(function () use ($id, $userId) {
            $content = FrontendContent::findOrFail($id);
            $oldPublished = $content->published_value ?? $content->default_value;
            $newPublished = $content->custom_value ?? $oldPublished;

            $content->update([
                'published_value' => $newPublished,
                'published_at' => now(),
                'published_by' => $userId,
                'last_modified_by' => $userId,
            ]);

            FrontendContentHistory::create([
                'frontend_content_id' => $content->id,
                'action' => 'published',
                'old_value' => $oldPublished,
                'new_value' => $newPublished,
                'user_id' => $userId,
            ]);

            self::clearCache($content->company_id);

            return $content;
        });
    }

    /**
     * Publish all pending drafts in the specified company scope.
     */
    public static function publishAll(?int $companyId, int $userId): int
    {
        return DB::transaction(function () use ($companyId, $userId) {
            $query = FrontendContent::query();

            if ($companyId === null) {
                $query->whereNull('company_id');
            } else {
                $query->where('company_id', $companyId);
            }

            $items = $query->whereNotNull('custom_value')->get();
            $count = 0;

            foreach ($items as $item) {
                if ($item->custom_value !== $item->published_value) {
                    $oldPublished = $item->published_value ?? $item->default_value;

                    $item->update([
                        'published_value' => $item->custom_value,
                        'published_at' => now(),
                        'published_by' => $userId,
                        'last_modified_by' => $userId,
                    ]);

                    FrontendContentHistory::create([
                        'frontend_content_id' => $item->id,
                        'action' => 'published',
                        'old_value' => $oldPublished,
                        'new_value' => $item->custom_value,
                        'user_id' => $userId,
                    ]);

                    $count++;
                }
            }

            self::clearCache($companyId);

            return $count;
        });
    }

    /**
     * Reset customized content back to standard system default.
     */
    public static function resetToDefault(int $id, int $userId): FrontendContent
    {
        return DB::transaction(function () use ($id, $userId) {
            $content = FrontendContent::findOrFail($id);
            $oldValue = $content->published_value ?? $content->custom_value ?? $content->default_value;

            $content->update([
                'custom_value' => null,
                'published_value' => null,
                'published_at' => now(),
                'published_by' => $userId,
                'last_modified_by' => $userId,
            ]);

            FrontendContentHistory::create([
                'frontend_content_id' => $content->id,
                'action' => 'reset_to_default',
                'old_value' => $oldValue,
                'new_value' => $content->default_value,
                'user_id' => $userId,
            ]);

            self::clearCache($content->company_id);

            return $content;
        });
    }

    /**
     * Invalidate caches for company or global scope.
     */
    public static function clearCache(?int $companyId = null): void
    {
        if ($companyId === null) {
            Cache::forget('frontend_content_dict_global');
        } else {
            Cache::forget('frontend_content_dict_company_' . $companyId);
        }
    }

    /**
     * Clear all frontend content caches.
     */
    public static function clearAllCaches(): void
    {
        Cache::forget('frontend_content_dict_global');

        // Forget for all existing companies
        $companyIds = DB::table('companies')->pluck('id');
        foreach ($companyIds as $id) {
            Cache::forget('frontend_content_dict_company_' . $id);
        }
    }

    /**
     * Get dictionary for client-side JavaScript / React injection.
     * Never exposes draft content unless in authorized preview session.
     */
    public static function getDictionaryForUser(?User $user): array
    {
        $companyId = $user?->company_id ?? $user?->primary_company?->id;
        $isPreview = false;

        if ($user && $user->canManageContent() && session('frontend_content_preview_mode', false)) {
            $isPreview = true;
        }

        return self::getDictionary($companyId, $isPreview);
    }

    /**
     * Check whether a print section or element is enabled for a given template and company.
     */
    public static function isPrintEnabled(string $templateSlug, string $sectionKey, ?int $companyId = null): bool
    {
        $specificKey = "print_toggle.{$templateSlug}.{$sectionKey}";
        $specific = self::get($specificKey, '__UNSET__', $companyId);
        if ($specific !== '__UNSET__') {
            return $specific === '1' || $specific === 'true';
        }

        $globalKey = "print_toggle.global.{$sectionKey}";
        $global = self::get($globalKey, '__UNSET__', $companyId);
        if ($global !== '__UNSET__') {
            return $global === '1' || $global === 'true';
        }

        return true;
    }

    /**
     * Resolve logo URL for a company or the global application.
     */
    public static function getLogoUrl(?int $companyId = null): ?string
    {
        if ($companyId !== null) {
            $companyLogo = DB::table('companies')->where('id', $companyId)->value('logo_path');
            if (!empty($companyLogo)) {
                return asset('storage/' . $companyLogo);
            }
        }

        $cmsLogo = self::get('branding.logo_path', '', $companyId);
        if (!empty($cmsLogo)) {
            return asset('storage/' . $cmsLogo);
        }

        return null;
    }

    /**
     * Create or update a CMS key and publish it immediately.
     */
    public static function upsertAndPublish(
        string $key,
        string $category,
        string $value,
        ?int $companyId,
        int $userId,
        ?string $defaultValue = null
    ): FrontendContent {
        return DB::transaction(function () use ($key, $category, $value, $companyId, $userId, $defaultValue) {
            $query = FrontendContent::where('key', $key);
            if ($companyId === null) {
                $query->whereNull('company_id');
            } else {
                $query->where('company_id', $companyId);
            }
            $content = $query->first();

            if (!$content) {
                $content = FrontendContent::create([
                    'key' => $key,
                    'category' => $category,
                    'default_value' => $defaultValue ?? $value,
                    'custom_value' => $value,
                    'published_value' => $value,
                    'company_id' => $companyId,
                    'last_modified_by' => $userId,
                    'published_by' => $userId,
                    'published_at' => now(),
                ]);
            } else {
                $oldValue = $content->published_value ?? $content->default_value;
                $content->update([
                    'custom_value' => $value,
                    'published_value' => $value,
                    'last_modified_by' => $userId,
                    'published_by' => $userId,
                    'published_at' => now(),
                ]);

                FrontendContentHistory::create([
                    'frontend_content_id' => $content->id,
                    'action' => 'published',
                    'old_value' => $oldValue,
                    'new_value' => $value,
                    'user_id' => $userId,
                ]);
            }

            self::clearCache($companyId);

            return $content;
        });
    }
}
