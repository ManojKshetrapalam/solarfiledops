<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\FrontendContent;
use App\Models\ServiceType;
use App\Services\FrontendContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentManagerController extends Controller
{
    protected function authorizeAccess(?int $companyId = null): void
    {
        $user = auth()->user();
        abort_unless($user && $user->canManageContent(), 403, 'Unauthorized. CMS access requires administrative permissions.');

        if ($companyId !== null && !$user->isSuperAdmin()) {
            abort_unless($user->canAccessCompany($companyId), 403, 'Unauthorized to manage content for this company.');
        }

        if ($companyId === null && !$user->isSuperAdmin()) {
            // Non-super-admins cannot alter global system defaults
            abort(403, 'Only Super Administrators can manage global system-wide wording defaults.');
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        abort_unless($user && $user->canManageContent(), 403, 'Unauthorized CMS access.');

        // Company scope selection
        $availableCompanies = $user->isSuperAdmin() ? Company::all() : $user->companies;
        $selectedCompanyId = $request->input('company_id');

        if ($selectedCompanyId !== null && $selectedCompanyId !== '' && $selectedCompanyId !== 'global') {
            $selectedCompanyId = (int) $selectedCompanyId;
            if (!$user->isSuperAdmin() && !$user->canAccessCompany($selectedCompanyId)) {
                abort(403, 'Unauthorized company selection.');
            }
        } else {
            // Default to first company if not super admin, otherwise 'global' (null)
            if (!$user->isSuperAdmin()) {
                $selectedCompanyId = $availableCompanies->first()?->id;
            } else {
                $selectedCompanyId = ($request->input('company_id') === 'global' || !$request->has('company_id')) ? null : (int) $selectedCompanyId;
            }
        }

        $query = FrontendContent::query();

        if ($selectedCompanyId === null) {
            $query->whereNull('company_id');
        } else {
            $query->where('company_id', $selectedCompanyId);
        }

        // Category filter
        $activeCategory = $request->input('category');
        if ($activeCategory && array_key_exists($activeCategory, FrontendContentService::CATEGORIES)) {
            $query->where('category', $activeCategory);
        }

        // Status filter
        $statusFilter = $request->input('status', 'all');
        if ($statusFilter === 'pending_draft') {
            $query->whereNotNull('custom_value')->whereRaw('(custom_value != published_value OR published_value IS NULL)');
        } elseif ($statusFilter === 'customized') {
            $query->where(function ($q) {
                $q->whereNotNull('published_value')->whereRaw('published_value != default_value')
                  ->orWhere(function ($q2) {
                      $q2->whereNotNull('custom_value')->whereRaw('custom_value != default_value');
                  });
            });
        } elseif ($statusFilter === 'default') {
            $query->whereNull('custom_value')->where(function ($q) {
                $q->whereNull('published_value')->orWhereRaw('published_value = default_value');
            });
        }

        // Search query
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                  ->orWhere('default_value', 'like', "%{$search}%")
                  ->orWhere('custom_value', 'like', "%{$search}%")
                  ->orWhere('published_value', 'like', "%{$search}%");
            });
        }

        $contents = $query->orderBy('category')->orderBy('key')->paginate(25)->withQueryString();

        // Counters for the current company scope
        $scopeBase = FrontendContent::query();
        if ($selectedCompanyId === null) {
            $scopeBase->whereNull('company_id');
        } else {
            $scopeBase->where('company_id', $selectedCompanyId);
        }

        $totalCount = (clone $scopeBase)->count();
        $pendingCount = (clone $scopeBase)->whereNotNull('custom_value')->whereRaw('(custom_value != published_value OR published_value IS NULL)')->count();
        $customizedCount = (clone $scopeBase)->where(function ($q) {
            $q->whereNotNull('published_value')->whereRaw('published_value != default_value')
              ->orWhere(function ($q2) {
                  $q2->whereNotNull('custom_value')->whereRaw('custom_value != default_value');
              });
        })->count();

        $previewActive = (bool) session('frontend_content_preview_mode', false);
        $activeTab = $request->input('tab', 'content');

        $selectedCompany = $selectedCompanyId ? Company::find($selectedCompanyId) : null;
        $serviceTypes = ServiceType::with('reportTemplate')->orderBy('id')->get();

        $printStates = [];
        foreach (FrontendContentService::PRINT_SECTIONS as $tplSlug => $tplConfig) {
            foreach (array_keys($tplConfig['sections']) as $secKey) {
                $printStates[$tplSlug][$secKey] = FrontendContentService::isPrintEnabled($tplSlug, $secKey, $selectedCompanyId);
            }
        }

        return view('admin.content_manager.index', [
            'contents' => $contents,
            'categories' => FrontendContentService::CATEGORIES,
            'activeCategory' => $activeCategory,
            'statusFilter' => $statusFilter,
            'availableCompanies' => $availableCompanies,
            'selectedCompanyId' => $selectedCompanyId,
            'selectedCompany' => $selectedCompany,
            'totalCount' => $totalCount,
            'pendingCount' => $pendingCount,
            'customizedCount' => $customizedCount,
            'previewActive' => $previewActive,
            'activeTab' => $activeTab,
            'serviceTypes' => $serviceTypes,
            'printSections' => FrontendContentService::PRINT_SECTIONS,
            'printStates' => $printStates,
        ]);
    }

    public function update(Request $request, FrontendContent $content)
    {
        $this->authorizeAccess($content->company_id);

        $request->validate([
            'custom_value' => 'required|string|max:3000',
        ]);

        // Security sanitization: strip script tags to prevent stored XSS
        $cleanValue = strip_tags($request->input('custom_value'), '<b><strong><i><em><u><a><span><br>');

        FrontendContentService::saveDraft($content->id, $cleanValue, auth()->id());

        if ($request->boolean('publish_now')) {
            FrontendContentService::publish($content->id, auth()->id());
            return back()->with('success', "Saved and published '{$content->key}' live! All new and previous reports now reflect this wording.");
        }

        return back()->with('success', "Draft saved for key '{$content->key}'. Click Publish or toggle Preview to verify.");
    }

    public function publish(Request $request, FrontendContent $content)
    {
        $this->authorizeAccess($content->company_id);

        FrontendContentService::publish($content->id, auth()->id());

        return back()->with('success', "Published '{$content->key}' live! Changes are now active for users.");
    }

    public function publishAll(Request $request)
    {
        $companyId = $request->input('company_id');
        if ($companyId === 'global' || $companyId === '' || $companyId === null) {
            $companyId = null;
        } else {
            $companyId = (int) $companyId;
        }

        $this->authorizeAccess($companyId);

        $count = FrontendContentService::publishAll($companyId, auth()->id());

        $scopeName = $companyId ? 'selected company' : 'global application';
        return back()->with('success', "Successfully published {$count} pending draft changes for {$scopeName}!");
    }

    public function reset(Request $request, FrontendContent $content)
    {
        $this->authorizeAccess($content->company_id);

        FrontendContentService::resetToDefault($content->id, auth()->id());

        return back()->with('success', "Reset '{$content->key}' to standard system default.");
    }

    public function history(FrontendContent $content)
    {
        $this->authorizeAccess($content->company_id);

        $histories = $content->histories()->with('user')->get();

        return response()->json([
            'key' => $content->key,
            'category' => $content->category,
            'default_value' => $content->default_value,
            'published_value' => $content->published_value,
            'custom_value' => $content->custom_value,
            'histories' => $histories,
        ]);
    }

    public function togglePreview(Request $request)
    {
        $user = auth()->user();
        abort_unless($user && $user->canManageContent(), 403);

        $current = (bool) session('frontend_content_preview_mode', false);
        session(['frontend_content_preview_mode' => !$current]);

        $status = !$current ? 'enabled' : 'disabled';
        return back()->with('success', "Live draft preview mode {$status}.");
    }

    public function createCompanyOverride(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'company_id' => 'required|integer|exists:companies,id',
        ]);

        $companyId = (int) $request->input('company_id');
        $this->authorizeAccess($companyId);

        $key = $request->input('key');

        // Check if override already exists
        $existing = FrontendContent::where('key', $key)->where('company_id', $companyId)->first();
        if ($existing) {
            return back()->with('info', "An override for '{$key}' already exists for this company.");
        }

        // Get global template
        $global = FrontendContent::where('key', $key)->whereNull('company_id')->firstOrFail();

        $override = FrontendContent::create([
            'key' => $global->key,
            'category' => $global->category,
            'default_value' => $global->default_value,
            'custom_value' => $global->published_value ?? $global->default_value,
            'published_value' => null,
            'company_id' => $companyId,
            'last_modified_by' => auth()->id(),
        ]);

        return back()->with('success', "Created company override for '{$key}'. You can now customize it independently.");
    }

    protected function resolveScopeCompanyId(?string $raw): ?int
    {
        if ($raw === null || $raw === '' || $raw === 'global') {
            return null;
        }
        return (int) $raw;
    }

    public function uploadLogo(Request $request)
    {
        $companyId = $this->resolveScopeCompanyId($request->input('company_id'));
        $this->authorizeAccess($companyId);

        $request->validate([
            'logo' => ['required', 'image', 'max:4096'],
        ]);

        if ($companyId !== null) {
            $company = Company::findOrFail($companyId);
            if ($company->logo_path && Storage::disk('public')->exists($company->logo_path)) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $path = $request->file('logo')->store('companies/logos', 'public');
            $company->update(['logo_path' => $path]);
            FrontendContentService::clearCache($companyId);

            return back()->with('success', "Logo updated for {$company->name}.");
        }

        $oldPath = FrontendContentService::get('branding.logo_path', '', null);
        if (!empty($oldPath) && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
        $path = $request->file('logo')->store('cms/logos', 'public');
        FrontendContentService::upsertAndPublish('branding.logo_path', 'branding', $path, null, auth()->id(), '');

        return back()->with('success', 'Global application logo updated and published.');
    }

    public function removeLogo(Request $request)
    {
        $companyId = $this->resolveScopeCompanyId($request->input('company_id'));
        $this->authorizeAccess($companyId);

        if ($companyId !== null) {
            $company = Company::findOrFail($companyId);
            if ($company->logo_path && Storage::disk('public')->exists($company->logo_path)) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $company->update(['logo_path' => null]);
            FrontendContentService::clearCache($companyId);

            return back()->with('success', "Logo removed for {$company->name}.");
        }

        $oldPath = FrontendContentService::get('branding.logo_path', '', null);
        if (!empty($oldPath) && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
        FrontendContentService::upsertAndPublish('branding.logo_path', 'branding', '', null, auth()->id(), '');

        return back()->with('success', 'Global application logo removed.');
    }

    public function updateCompanyBranding(Request $request, Company $company)
    {
        $this->authorizeAccess($company->id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'legal_name' => ['nullable', 'string', 'max:255'],
            'report_header_info' => ['nullable', 'string', 'max:1000'],
            'report_footer_info' => ['nullable', 'string', 'max:1000'],
        ]);

        $company->update($validated);
        FrontendContentService::clearCache($company->id);

        return back()->with('success', "Company identity & report header/footer updated for {$company->name}.");
    }

    public function updateFormName(Request $request, ServiceType $serviceType)
    {
        $user = auth()->user();
        abort_unless($user && $user->canManageContent(), 403, 'Unauthorized.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'template_name' => ['nullable', 'string', 'max:255'],
        ]);

        $serviceType->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? $serviceType->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (!empty($validated['template_name']) && $serviceType->reportTemplate) {
            $serviceType->reportTemplate->update(['name' => $validated['template_name']]);
        }

        return back()->with('success', "Form name updated to '{$serviceType->name}'.");
    }

    public function updatePrintSettings(Request $request)
    {
        $companyId = $this->resolveScopeCompanyId($request->input('company_id'));
        $this->authorizeAccess($companyId);

        $templateSlug = $request->input('template_slug');
        $sections = FrontendContentService::PRINT_SECTIONS[$templateSlug]['sections'] ?? null;
        abort_unless($sections !== null, 404, 'Unknown report template.');

        $enabledMap = $request->input('sections', []);
        foreach (array_keys($sections) as $secKey) {
            $isEnabled = !empty($enabledMap[$secKey]);
            FrontendContentService::upsertAndPublish(
                "print_toggle.{$templateSlug}.{$secKey}",
                'reports_print',
                $isEnabled ? '1' : '0',
                $companyId,
                auth()->id(),
                '1'
            );
        }

        $label = FrontendContentService::PRINT_SECTIONS[$templateSlug]['label'];
        return back()->with('success', "Print visibility settings saved & published for {$label}.");
    }
}
