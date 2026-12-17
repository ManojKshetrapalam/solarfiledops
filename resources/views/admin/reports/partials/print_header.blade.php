@php
    $tplSlug = $templateSlug ?? ($report->template?->slug ?? 'service_report');
    $companyId = $report->company_id;
    $logoUrl = print_enabled($tplSlug, 'logo', $companyId) ? app_logo_url($companyId) : null;
    $showContact = print_enabled($tplSlug, 'header_contact', $companyId);
    $badgeTitle = frontend_content("reports_print.title_{$tplSlug}", $title ?? 'SERVICE REPORT', $companyId);
@endphp
<div class="flex items-start justify-between border-b-2 border-slate-900 pb-3 mb-3 gap-4">
    <div class="flex items-start gap-3">
        @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $report->company?->name }}" class="h-14 max-w-[140px] object-contain shrink-0">
        @endif
        <div>
            <h1 class="text-xl font-extrabold tracking-tight uppercase">{{ $report->company?->legal_name ?: ($report->company?->name ?? frontend_content('branding.legal_name', 'Sun on Earth Solar Solutions', $companyId)) }}</h1>
            @if($showContact && $report->company)
                <p class="text-[11px] text-slate-600 max-w-lg mt-0.5">{{ $report->company->report_header_info ?? ($report->company->certification_info ? $report->company->certification_info . ' | ' . $report->company->website : $report->company->address) }}</p>
                <p class="text-[10px] text-slate-500">Phone: {{ $report->company->phone ?? '—' }} | Email: {{ $report->company->email ?? '—' }}</p>
            @endif
        </div>
    </div>
    <div class="text-right shrink-0">
        <span class="inline-block px-3 py-1 bg-slate-900 text-white font-extrabold text-sm uppercase tracking-wider rounded">
            {!! str_replace(['<', '>'], ['&lt;', '&gt;'], $badgeTitle) !!}
        </span>
        @if(!empty($srTitle))
            <span class="sr-only">{!! str_replace(['<', '>'], ['&lt;', '&gt;'], $srTitle) !!}</span>
        @endif
        @if(print_enabled($tplSlug, 'job_number', $companyId))
            @if($report->service)
                <p class="font-mono font-bold text-xs mt-1">{{ frontend_content('reports_print.job_number', 'Job #', $companyId) }}: #{{ $report->service->service_number }}</p>
            @else
                <p class="font-mono font-bold text-xs mt-1">NO: {{ $report->report_number }}</p>
            @endif
        @endif
    </div>
</div>
