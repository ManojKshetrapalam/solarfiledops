<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_types')) {
            return;
        }

        $updates = [
            'routine_service' => [
                'name' => 'Periodic Service & Maintenance',
                'report_template_slug' => 'service_report',
                'is_active' => true,
            ],
            'installation_structure' => [
                'name' => 'Installation Part 1: Structure & Module Mounting',
                'report_template_slug' => 'installation_structure',
                'is_active' => true,
            ],
            'installation_electrical' => [
                'name' => 'Installation Part 2: Electrical & Cabling',
                'report_template_slug' => 'installation_electrical',
                'is_active' => true,
            ],
            'installation_commissioning' => [
                'name' => 'Installation Part 3: Inverter (PCU) & Commissioning',
                'report_template_slug' => 'installation_commissioning',
                'is_active' => true,
            ],
            'site_inspection' => [
                'name' => 'Site Inspection & Feasibility Survey',
                'report_template_slug' => 'site_inspection',
                'is_active' => true,
            ],
            'complaint_attending' => [
                'name' => 'Complaint Attending & Breakdown',
                'report_template_slug' => 'complaint_attending',
                'is_active' => true,
            ],
            'daily_work_report' => [
                'name' => 'Daily Work Report',
                'report_template_slug' => 'daily_work_report',
                'is_active' => true,
            ],
            'customer_feedback' => [
                'name' => 'Customer Feedback & Satisfaction Survey',
                'report_template_slug' => 'customer_feedback',
                'is_active' => true,
            ],
            // Deactivate redundant / overlapping types from dispatch dropdown while preserving historical records
            'module_inspection' => [
                'name' => 'Solar Module Inspection',
                'report_template_slug' => 'service_report',
                'is_active' => false,
            ],
            'breakdown_maintenance' => [
                'name' => 'Complaints & Maintenance',
                'report_template_slug' => 'complaint_attending',
                'is_active' => false,
            ],
            'service_report' => [
                'report_template_slug' => 'service_report',
                'is_active' => false,
            ],
            'preventive_maintenance' => [
                'report_template_slug' => 'service_report',
                'is_active' => false,
            ],
        ];

        foreach ($updates as $code => $data) {
            DB::table('service_types')->where('code', $code)->update($data);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('service_types')) {
            return;
        }

        DB::table('service_types')
            ->whereIn('code', ['module_inspection', 'breakdown_maintenance', 'service_report', 'preventive_maintenance'])
            ->update(['is_active' => true]);
    }
};
