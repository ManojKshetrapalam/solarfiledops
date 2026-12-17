<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Report - {{ $report->report_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-white text-slate-900 text-xs p-6 max-w-4xl mx-auto font-sans leading-tight">
    <!-- Floating Print Action (Hidden during Print) -->
    <div class="no-print fixed top-4 right-4 z-50 flex items-center gap-2">
        <button onclick="window.print()" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-xs shadow-lg flex items-center gap-1.5 transition-all">
            <svg class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Print / Save PDF
        </button>
        <button onclick="window.close()" class="px-2.5 py-1.5 bg-white/95 hover:bg-slate-100 text-slate-700 font-semibold rounded-lg text-xs border border-slate-300 shadow-md">
            Close
        </button>
    </div>

    @php
        $reportCompanyId = $report->company_id ?? $report->service?->company_id;
    @endphp

    <!-- Official Header -->
    <div class="border-2 border-slate-900 p-4 mb-4">
        @include('admin.reports.partials.print_header', [
            'report' => $report,
            'templateSlug' => 'service_report',
            'title' => 'SERVICE REPORT',
        ])

        @if(print_enabled('service_report', 'customer_details', $reportCompanyId))
        <!-- Customer & Service Header -->
        <div class="grid grid-cols-2 gap-4 text-xs">
            <div class="border border-slate-300 p-2.5 rounded bg-slate-50/50">
                <strong class="block uppercase font-bold text-[10px] text-slate-500 mb-1">{{ frontend_content('form_sections.service_report.customer_address', 'Customer Name & Address', $reportCompanyId) }}</strong>
                <p class="font-bold text-sm text-slate-900">{{ $report->customer?->name ?? 'Internal / General Operations' }}</p>
                <p class="text-slate-700 mt-0.5">{{ $report->site?->name ?? 'General Site' }}</p>
                <p class="text-slate-600 text-[11px]">{{ $report->site?->address ?? '' }}</p>
                @if($report->customer?->phone)
                    <p class="text-slate-700 font-semibold text-[11px] mt-0.5">Phone: {{ $report->customer->phone }}</p>
                @endif
            </div>

            <div class="border border-slate-300 p-2.5 rounded bg-slate-50/50 space-y-1">
                <div class="flex justify-between">
                    <span class="text-slate-500 font-semibold">{{ frontend_content('form_sections.service_report.service_date_time', 'Service Date & Time', $reportCompanyId) }}:</span>
                    <strong class="text-slate-900">{{ $sections['customer_details']['service_date'] ?? '—' }} {{ $sections['customer_details']['service_time'] ?? '' }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-semibold">{{ frontend_content('form_sections.service_report.system_capacity', 'System Capacity Installed', $reportCompanyId) }}:</span>
                    <strong class="text-slate-900">{{ $sections['system_details']['system_capacity'] ?? '—' }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-semibold">{{ frontend_content('form_sections.service_report.installation_date', 'Date of Installation', $reportCompanyId) }}:</span>
                    <span class="text-slate-900">{{ $sections['system_details']['date_of_installation'] ?? '—' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-semibold">{{ frontend_content('form_sections.service_report.contact_phones', 'Contact Phones', $reportCompanyId) }}:</span>
                    <span class="text-slate-900">{{ $sections['customer_details']['phone_head'] ?? '' }} / {{ $sections['customer_details']['phone_incharge'] ?? '' }}</span>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- TEST CONDUCTED -->
    <div class="border border-slate-900 mb-4">
        <div class="bg-slate-900 text-white px-3 py-1 font-bold text-xs uppercase tracking-wider">
            {{ frontend_content('form_sections.service_report.test_conducted_banner', 'Test Conducted & Inspection Details', $reportCompanyId) }}
        </div>

        <div class="p-3 space-y-3">
            <!-- Solar Module Inspection -->
            @if(print_enabled('service_report', 'module_inspection', $reportCompanyId))
            <div>
                <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                    1. {{ frontend_content('form_sections.service_report.module_inspection', 'Solar Module Inspection', $reportCompanyId) }}
                </h3>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="text-slate-500 block text-[10px]">Condition:</span> <strong>{{ strtoupper(str_replace('_', ' ', $sections['module_inspection']['condition'] ?? '—')) }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Current (Amps):</span> <strong>{{ $sections['module_inspection']['meter_amps'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Voltage (Volts):</span> <strong>{{ $sections['module_inspection']['meter_volts'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Remarks:</span> <span>{{ $sections['module_inspection']['remarks'] ?? '—' }}</span></div>
                </div>
            </div>
            @endif

            <!-- Structure Inspection -->
            @if(print_enabled('service_report', 'structure_inspection', $reportCompanyId))
            <div>
                <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                    2. {{ frontend_content('form_sections.service_report.structure_inspection', 'Structure Inspection', $reportCompanyId) }}
                </h3>
                <div class="grid grid-cols-4 gap-2">
                    <div><span class="text-slate-500 block text-[10px]">Condition (Rigidity):</span> <strong>{{ strtoupper(str_replace('_', ' ', $sections['structure_inspection']['condition'] ?? '—')) }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Materials Used:</span> <strong>{{ $sections['structure_inspection']['materials_used'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Condition (Coating/Fasteners):</span> <strong>{{ strtoupper(str_replace('_', ' ', $sections['structure_inspection']['coating_condition'] ?? '—')) }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Remarks:</span> <span>{{ $sections['structure_inspection']['remarks'] ?? '—' }}</span></div>
                </div>
            </div>
            @endif

            <!-- Power Conditioning Unit -->
            @if(print_enabled('service_report', 'pcu_inspection', $reportCompanyId))
            <div>
                <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                    3. {{ frontend_content('form_sections.service_report.pcu_inspection', 'Power Conditioning Unit (PCU)', $reportCompanyId) }}
                </h3>
                <div class="grid grid-cols-6 gap-2">
                    <div><span class="text-slate-500 block text-[10px]">Capacity:</span> <strong>{{ $sections['pcu_inspection']['capacity'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Phase:</span> <span>{{ $sections['pcu_inspection']['phase'] ?? '—' }}</span></div>
                    <div><span class="text-slate-500 block text-[10px]">Voltage Phase I:</span> <strong>{{ $sections['pcu_inspection']['voltage_phase_1'] ?? '—' }} V</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Voltage Phase II:</span> <strong>{{ $sections['pcu_inspection']['voltage_phase_2'] ?? '—' }} V</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Voltage Phase III:</span> <strong>{{ $sections['pcu_inspection']['voltage_phase_3'] ?? '—' }} V</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Current:</span> <strong>{{ $sections['pcu_inspection']['current'] ?? '—' }}</strong></div>
                </div>
                <div class="grid grid-cols-3 gap-2 mt-2 pt-1 border-t border-slate-100">
                    <div><span class="text-slate-500 block text-[10px]">Condition:</span> {{ $sections['pcu_inspection']['condition'] ?? '—' }}</div>
                    <div><span class="text-slate-500 block text-[10px]">Solar Readings:</span> {{ $sections['pcu_inspection']['solar_readings'] ?? '—' }}</div>
                    <div><span class="text-slate-500 block text-[10px]">Array / Battery V:</span> {{ $sections['pcu_inspection']['array_voltage'] ?? '—' }} / {{ $sections['pcu_inspection']['battery_voltage'] ?? '—' }}</div>
                </div>
            </div>
            @endif

            <!-- Battery Inspection -->
            @if(print_enabled('service_report', 'battery_inspection', $reportCompanyId))
            <div>
                <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                    4. {{ frontend_content('form_sections.service_report.battery_inspection', 'Battery Inspection', $reportCompanyId) }}
                </h3>
                <div class="grid grid-cols-6 gap-2">
                    <div><span class="text-slate-500 block text-[10px]">Capacity:</span> <strong>{{ $sections['battery_inspection']['battery_capacity'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">No of Batteries:</span> <strong>{{ $sections['battery_inspection']['number_of_batteries'] ?? '—' }}</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">Voltage:</span> <strong>{{ $sections['battery_inspection']['battery_voltage'] ?? '—' }} V</strong></div>
                    <div><span class="text-slate-500 block text-[10px]">{{ frontend_content('form_labels.service_report.water_before', 'Water Before', $reportCompanyId) }}:</span> {{ $sections['battery_inspection']['distilled_water_before'] ?? '—' }}</div>
                    <div><span class="text-slate-500 block text-[10px]">{{ frontend_content('form_labels.service_report.water_after', 'Water After', $reportCompanyId) }}:</span> {{ $sections['battery_inspection']['distilled_water_after'] ?? '—' }}</div>
                    <div><span class="text-slate-500 block text-[10px]">Connectors:</span> {{ $sections['battery_inspection']['battery_connectors'] ?? '—' }}</div>
                </div>
            </div>
            @endif

            <!-- Complaint Details -->
            @if(print_enabled('service_report', 'complaint_details', $reportCompanyId) && (!empty($sections['complaint_details']['complaint_details']) || !empty($sections['complaint_details']['rectified_report_detailed'])))
                <div>
                    <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                        5. {{ frontend_content('form_sections.service_report.complaint_details', 'Complaint & Rectification Report', $reportCompanyId) }}
                    </h3>
                    <p class="text-[11px]"><strong class="text-slate-600">Complaint:</strong> {{ $sections['complaint_details']['complaint_details'] }}</p>
                    <p class="text-[11px] mt-0.5"><strong class="text-slate-600">Rectified Report:</strong> {{ $sections['complaint_details']['rectified_report_detailed'] }}</p>
                </div>
            @endif

            <!-- General Remarks -->
            @if(print_enabled('service_report', 'remarks', $reportCompanyId))
            <div>
                <h3 class="font-bold text-[11px] uppercase tracking-wider text-slate-800 border-b border-slate-200 pb-1 mb-1.5">
                    6. {{ frontend_content('form_sections.service_report.remarks', 'General Remarks', $reportCompanyId) }}
                </h3>
                <p class="text-[11px]">{{ $sections['remarks']['general_remarks'] ?? 'Routine inspection completed successfully.' }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Photo Evidences in Print -->
    @if($report->photos->count() > 0 && print_enabled('service_report', 'photos', $reportCompanyId))
        <div class="border border-slate-900 mb-4 page-break-inside-avoid">
            <div class="bg-slate-900 text-white px-3 py-1 font-bold text-xs uppercase tracking-wider">
                Inspection Photographic Evidence
            </div>
            <div class="p-3 grid grid-cols-4 gap-2">
                @foreach($report->photos->take(4) as $photo)
                    <div class="border border-slate-200 p-1 rounded text-center">
                        <img src="{{ $photo->url }}" alt="Evidence" class="w-full h-24 object-cover rounded mb-1">
                        <span class="font-bold text-[9px] uppercase block">{{ str_replace('_', ' ', $photo->section_key) }}</span>
                        @if(print_enabled('service_report', 'footer', $reportCompanyId))
                            <span class="text-[8px] text-slate-500">{{ $photo->captured_at?->format('d M Y, h:i A') }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Official Sign-off Table -->
    @if(print_enabled('service_report', 'signatures', $reportCompanyId))
    <div class="border-2 border-slate-900 grid grid-cols-3 divide-x-2 divide-slate-900 text-center">
        <!-- Service Done By -->
        <div class="p-3 flex flex-col justify-between h-28">
            <span class="font-bold text-[10px] uppercase text-slate-500">Service Done By</span>
            <div class="my-auto">
                <p class="font-bold text-sm text-slate-900">{{ $report->engineer->name }}</p>
                <p class="text-[10px] text-slate-500">{{ frontend_content('reports_print.service_engineer', 'Service Engineer / Technician', $reportCompanyId) }}</p>
            </div>
            <span class="text-[9px] text-slate-400 border-t pt-0.5">Engineer Signature & Date</span>
        </div>

        <!-- Checked By -->
        <div class="p-3 flex flex-col justify-between h-28">
            <span class="font-bold text-[10px] uppercase text-slate-500">Checked By (Client)</span>
            <div class="my-auto text-center">
                @if(!empty($sections['remarks']['client_signature']))
                    <img src="{{ $sections['remarks']['client_signature'] }}" alt="Client Signature" class="max-h-9 object-contain mx-auto mb-0.5">
                @endif
                <p class="font-bold text-xs text-slate-900 leading-tight">{{ $sections['remarks']['checked_by_name'] ?? '—' }}</p>
                <p class="text-[9px] text-slate-500">Phone: {{ $sections['remarks']['checked_by_phone'] ?? '—' }}</p>
                @if(!empty($sections['remarks']['client_confirmed']))
                    <p class="text-[8px] text-emerald-700 font-semibold">(Work Inspected & Verified)</p>
                @endif
            </div>
            <span class="text-[9px] text-slate-400 border-t pt-0.5">{{ frontend_content('reports_print.client_signature', 'Client Signature & Seal', $reportCompanyId) }}</span>
        </div>

        <!-- For Office Use -->
        <div class="p-3 flex flex-col justify-between h-28 bg-slate-50/60">
            <span class="font-bold text-[10px] uppercase text-slate-500">{{ frontend_content('reports_print.verified_by', 'Verified by', $reportCompanyId) }}</span>
            <div class="my-auto">
                <p class="font-bold text-sm text-slate-900">{{ $report->reviewer?->name ?? frontend_content('reports_print.admin_operations', 'Admin Operations', $reportCompanyId) }}</p>
                <p class="text-[10px] text-emerald-700 font-semibold">{{ $report->isApproved() ? 'STATUS: APPROVED' : 'STATUS: ' . strtoupper($report->status) }}</p>
                @if(print_enabled('service_report', 'footer', $reportCompanyId))
                    <p class="text-[9px] text-slate-400">{{ $report->approved_at?->format('d M Y, h:i A') }}</p>
                @endif
            </div>
            <span class="text-[9px] text-slate-400 border-t pt-0.5">{{ frontend_content('reports_print.admin_operations', 'Admin Operations', $reportCompanyId) }}</span>
        </div>
    </div>
    @endif

    @if(print_enabled('service_report', 'footer', $reportCompanyId) && $report->company?->report_footer_info)
        <p class="text-[10px] text-slate-500 text-center mt-3">{{ $report->company->report_footer_info }}</p>
    @endif
</body>
</html>
