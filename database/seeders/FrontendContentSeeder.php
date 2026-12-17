<?php

namespace Database\Seeders;

use App\Models\FrontendContent;
use App\Services\FrontendContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FrontendContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            // 1. Application Branding
            ['key' => 'branding.app_name', 'category' => 'branding', 'default_value' => 'Sun on Earth Solar Group'],
            ['key' => 'branding.legal_name', 'category' => 'branding', 'default_value' => 'Sun on Earth Solar Solutions Pvt Ltd'],
            ['key' => 'branding.tagline', 'category' => 'branding', 'default_value' => 'Field Operations & Service Management'],
            ['key' => 'branding.footer_text', 'category' => 'branding', 'default_value' => 'Sun on Earth Solar Solutions Pvt Ltd • Solar Field Management System'],
            ['key' => 'branding.logo_path', 'category' => 'branding', 'default_value' => ''],

            // 2. Dashboard
            ['key' => 'dashboard.title', 'category' => 'dashboard', 'default_value' => 'Operations Dashboard'],
            ['key' => 'dashboard.stats_active_jobs', 'category' => 'dashboard', 'default_value' => 'Active Jobs'],
            ['key' => 'dashboard.stats_pending_verification', 'category' => 'dashboard', 'default_value' => 'Pending Verification'],
            ['key' => 'dashboard.stats_completed_services', 'category' => 'dashboard', 'default_value' => 'Completed Services'],
            ['key' => 'dashboard.recent_activity', 'category' => 'dashboard', 'default_value' => 'Recent Operational Activity'],

            // 3. Navigation and Menus
            ['key' => 'navigation.dashboard', 'category' => 'navigation', 'default_value' => 'Dashboard'],
            ['key' => 'navigation.companies', 'category' => 'navigation', 'default_value' => 'Companies'],
            ['key' => 'navigation.technicians', 'category' => 'navigation', 'default_value' => 'Engineers / Technicians'],
            ['key' => 'navigation.customers', 'category' => 'navigation', 'default_value' => 'Customers'],
            ['key' => 'navigation.systems', 'category' => 'navigation', 'default_value' => 'Solar Plants / Systems'],
            ['key' => 'navigation.services', 'category' => 'navigation', 'default_value' => 'Service & Maintenance'],
            ['key' => 'navigation.reports', 'category' => 'navigation', 'default_value' => 'Maintenance & Service Reports'],
            ['key' => 'navigation.analytics', 'category' => 'navigation', 'default_value' => 'Reporting & Analytics'],
            ['key' => 'navigation.notifications', 'category' => 'navigation', 'default_value' => 'Notifications'],
            ['key' => 'navigation.audit_logs', 'category' => 'navigation', 'default_value' => 'Audit Trail'],
            ['key' => 'navigation.data_management', 'category' => 'navigation', 'default_value' => 'Import Data'],
            ['key' => 'navigation.content_manager', 'category' => 'navigation', 'default_value' => 'Frontend Content Manager'],

            // 4. Module Names
            ['key' => 'modules.service_operations', 'category' => 'modules', 'default_value' => 'Service Operations & Maintenance'],
            ['key' => 'modules.insights_controls', 'category' => 'modules', 'default_value' => 'Insights & Controls'],
            ['key' => 'modules.governance', 'category' => 'modules', 'default_value' => 'Administration & Governance'],
            ['key' => 'modules.daily_work', 'category' => 'modules', 'default_value' => 'Daily Work Report'],
            ['key' => 'modules.customer_feedback', 'category' => 'modules', 'default_value' => 'Customer Feedback'],
            ['key' => 'modules.installation', 'category' => 'modules', 'default_value' => 'Installation & Commissioning'],

            // 5. Page Headings
            ['key' => 'headings.services_index', 'category' => 'headings', 'default_value' => 'Service Operations & Maintenance'],
            ['key' => 'headings.services_create', 'category' => 'headings', 'default_value' => 'Dispatch New Service / Job'],
            ['key' => 'headings.reports_index', 'category' => 'headings', 'default_value' => 'Maintenance & Service Reports'],
            ['key' => 'headings.submitted_reports', 'category' => 'headings', 'default_value' => 'Submitted Reports'],
            ['key' => 'headings.companies_index', 'category' => 'headings', 'default_value' => 'Companies'],
            ['key' => 'headings.employees_index', 'category' => 'headings', 'default_value' => 'Field Engineers & Technicians'],
            ['key' => 'headings.customers_index', 'category' => 'headings', 'default_value' => 'Customers'],
            ['key' => 'headings.customers_subtitle', 'category' => 'headings', 'default_value' => 'Domestic / Non-domestic & Institutions'],

            // 6. Form Labels
            ['key' => 'form_labels.company', 'category' => 'form_labels', 'default_value' => 'Company'],
            ['key' => 'form_labels.customer', 'category' => 'form_labels', 'default_value' => 'Customer'],
            ['key' => 'form_labels.site', 'category' => 'form_labels', 'default_value' => 'Site / Solar Plant'],
            ['key' => 'form_labels.service_type', 'category' => 'form_labels', 'default_value' => 'Service / Maintenance Type'],
            ['key' => 'form_labels.assigned_engineer', 'category' => 'form_labels', 'default_value' => 'Assigned Engineers / Technicians'],
            ['key' => 'form_labels.scheduled_date', 'category' => 'form_labels', 'default_value' => 'Scheduled Date'],
            ['key' => 'form_labels.priority', 'category' => 'form_labels', 'default_value' => 'Priority'],
            ['key' => 'form_labels.description', 'category' => 'form_labels', 'default_value' => 'Description / Instructions'],

            // 7. Form Placeholders
            ['key' => 'form_placeholders.search_services', 'category' => 'form_placeholders', 'default_value' => 'Search by Job #, customer, or site...'],
            ['key' => 'form_placeholders.search_companies', 'category' => 'form_placeholders', 'default_value' => 'Search companies...'],
            ['key' => 'form_placeholders.search_employees', 'category' => 'form_placeholders', 'default_value' => 'Search by name, email, employee code...'],
            ['key' => 'form_placeholders.search_customers', 'category' => 'form_placeholders', 'default_value' => 'Search by name, phone, email...'],
            ['key' => 'form_placeholders.service_notes', 'category' => 'form_placeholders', 'default_value' => 'Add operational instructions or notes for the technician...'],

            // 8. Buttons and Actions
            ['key' => 'buttons.create_service', 'category' => 'buttons', 'default_value' => '+ Create Service/ Maintainance'],
            ['key' => 'buttons.create_company', 'category' => 'buttons', 'default_value' => '+ Add Company'],
            ['key' => 'buttons.create_employee', 'category' => 'buttons', 'default_value' => '+ Add Engineer / Staff'],
            ['key' => 'buttons.approve', 'category' => 'buttons', 'default_value' => 'Approve'],
            ['key' => 'buttons.reject', 'category' => 'buttons', 'default_value' => 'Reject'],
            ['key' => 'buttons.request_correction', 'category' => 'buttons', 'default_value' => 'Request Correction'],
            ['key' => 'buttons.save_changes', 'category' => 'buttons', 'default_value' => 'Save Changes'],
            ['key' => 'buttons.publish', 'category' => 'buttons', 'default_value' => 'Publish Changes'],
            ['key' => 'buttons.reset_default', 'category' => 'buttons', 'default_value' => 'Reset to Default'],
            ['key' => 'buttons.print', 'category' => 'buttons', 'default_value' => 'Print / Download PDF'],

            // 9. Notifications and Messages
            ['key' => 'notifications.title', 'category' => 'notifications', 'default_value' => 'System Notifications'],
            ['key' => 'notifications.mark_all_read', 'category' => 'notifications', 'default_value' => 'Mark all as read'],
            ['key' => 'notifications.no_notifications', 'category' => 'notifications', 'default_value' => 'No notifications found'],
            ['key' => 'notifications.report_submitted', 'category' => 'notifications', 'default_value' => 'A field report has been submitted for verification'],

            // 10. PDF and Printable Reports
            ['key' => 'reports_print.verified_by', 'category' => 'reports_print', 'default_value' => 'Verified by'],
            ['key' => 'reports_print.admin_operations', 'category' => 'reports_print', 'default_value' => 'Admin Operations'],
            ['key' => 'reports_print.service_engineer', 'category' => 'reports_print', 'default_value' => 'Service Engineer / Technician'],
            ['key' => 'reports_print.commissioned_by', 'category' => 'reports_print', 'default_value' => 'Commissioned By'],
            ['key' => 'reports_print.client_signature', 'category' => 'reports_print', 'default_value' => 'Client Signature & Seal'],
            ['key' => 'reports_print.job_number', 'category' => 'reports_print', 'default_value' => 'Job #'],
            ['key' => 'reports_print.customer_contact', 'category' => 'reports_print', 'default_value' => 'Customer Contact (Authority)'],
            ['key' => 'reports_print.authorised_incharge', 'category' => 'reports_print', 'default_value' => 'Authorised / Incharge'],
            ['key' => 'reports_print.title_service_report', 'category' => 'reports_print', 'default_value' => 'SERVICE REPORT'],
            ['key' => 'reports_print.title_installation_structure', 'category' => 'reports_print', 'default_value' => 'PART 2: SYSTEM INSTALLATION & COMMISSIONING (STRUCTURE & MODULES)'],
            ['key' => 'reports_print.title_installation_electrical', 'category' => 'reports_print', 'default_value' => 'PART 3: ELECTRICAL & COMMISSIONING'],
            ['key' => 'reports_print.title_installation_commissioning', 'category' => 'reports_print', 'default_value' => 'PART 1: PCU & COMMISSIONING'],
            ['key' => 'reports_print.title_site_inspection', 'category' => 'reports_print', 'default_value' => 'SITE INSPECTION SURVEY REPORT'],
            ['key' => 'reports_print.title_complaint_attending', 'category' => 'reports_print', 'default_value' => 'COMPLAINT ATTENDING SHEET'],
            ['key' => 'reports_print.title_daily_work_report', 'category' => 'reports_print', 'default_value' => 'DAILY WORK TIMESHEET & CONVEYANCE'],
            ['key' => 'reports_print.title_customer_feedback', 'category' => 'reports_print', 'default_value' => 'CUSTOMER FEEDBACK & SATISFACTION FORM'],
            ['key' => 'reports_print.feedback_company_title', 'category' => 'reports_print', 'default_value' => 'SUN ON EARTH SOLAR TECHNOLOGIES'],

            // 10b. Form Titles & Section Headings
            ['key' => 'form_sections.service_report.title', 'category' => 'form_sections', 'default_value' => 'Solar Service & Maintenance Report'],
            ['key' => 'form_sections.service_report.system_details', 'category' => 'form_sections', 'default_value' => 'System Details'],
            ['key' => 'form_sections.service_report.module_inspection', 'category' => 'form_sections', 'default_value' => 'Module Inspection'],
            ['key' => 'form_sections.service_report.structure_inspection', 'category' => 'form_sections', 'default_value' => 'Structure Inspection'],
            ['key' => 'form_sections.service_report.pcu_inspection', 'category' => 'form_sections', 'default_value' => 'PCU / Inverter Inspection'],
            ['key' => 'form_sections.service_report.battery_inspection', 'category' => 'form_sections', 'default_value' => 'Battery Inspection'],
            ['key' => 'form_sections.service_report.complaint_details', 'category' => 'form_sections', 'default_value' => 'Complaint / Observation Details'],
            ['key' => 'form_sections.service_report.remarks', 'category' => 'form_sections', 'default_value' => 'Remarks & Recommendations'],
            ['key' => 'form_sections.installation_structure.title', 'category' => 'form_sections', 'default_value' => 'Installation: Structure & Module Mounting'],
            ['key' => 'form_sections.installation_electrical.title', 'category' => 'form_sections', 'default_value' => 'Installation: Electrical & Cabling'],
            ['key' => 'form_sections.installation_commissioning.title', 'category' => 'form_sections', 'default_value' => 'Installation: Inverter (PCU) & Commissioning'],
            ['key' => 'form_sections.site_inspection.title', 'category' => 'form_sections', 'default_value' => 'Site Inspection Feasibility Survey'],
            ['key' => 'form_sections.complaint_attending.title', 'category' => 'form_sections', 'default_value' => 'Complaint Attending Sheet'],
            ['key' => 'form_sections.daily_work_report.title', 'category' => 'form_sections', 'default_value' => 'Daily Work Report Timesheet'],
            ['key' => 'form_sections.customer_feedback.title', 'category' => 'form_sections', 'default_value' => 'Customer Feedback & Satisfaction Survey'],

            // 10c. Detailed Form & Report Section/Field Wordings (Shared across Forms, Review & Print)
            ['key' => 'form_sections.service_report.test_conducted_banner', 'category' => 'form_sections', 'default_value' => 'Test Conducted & Inspection Details'],
            ['key' => 'form_sections.service_report.customer_address', 'category' => 'form_labels', 'default_value' => 'Customer Name & Address'],
            ['key' => 'form_sections.service_report.service_date_time', 'category' => 'form_labels', 'default_value' => 'Service Date & Time'],
            ['key' => 'form_sections.service_report.system_capacity', 'category' => 'form_labels', 'default_value' => 'System Capacity Installed'],
            ['key' => 'form_sections.service_report.installation_date', 'category' => 'form_labels', 'default_value' => 'Date of Installation'],
            ['key' => 'form_sections.service_report.contact_phones', 'category' => 'form_labels', 'default_value' => 'Contact Phones'],
            ['key' => 'form_labels.service_report.water_before', 'category' => 'form_labels', 'default_value' => 'Water Before (L)'],
            ['key' => 'form_labels.service_report.water_after', 'category' => 'form_labels', 'default_value' => 'Water After (L)'],

            // Installation Structure
            ['key' => 'form_sections.installation_structure.banner', 'category' => 'form_sections', 'default_value' => 'Structure & Module Mounting Specifications'],
            ['key' => 'form_sections.installation_structure.material_receipt', 'category' => 'form_sections', 'default_value' => 'Solar Modules & Material Receipt'],
            ['key' => 'form_sections.installation_structure.structure_assembly', 'category' => 'form_sections', 'default_value' => 'Structure Assembly & Alignment'],
            ['key' => 'form_sections.installation_structure.module_mounting', 'category' => 'form_sections', 'default_value' => 'Module Mounting & Wind Safety'],
            ['key' => 'form_sections.installation_structure.milestones', 'category' => 'form_sections', 'default_value' => 'Milestones Completed & Quality Verification'],

            // Installation Electrical
            ['key' => 'form_sections.installation_electrical.banner', 'category' => 'form_sections', 'default_value' => 'Earthing, Cabling & Electrical Distribution Work'],
            ['key' => 'form_sections.installation_electrical.earthing', 'category' => 'form_sections', 'default_value' => 'Earthing System & Measured Resistance'],
            ['key' => 'form_sections.installation_electrical.ajb', 'category' => 'form_sections', 'default_value' => 'AJB & String Array Configuration'],
            ['key' => 'form_sections.installation_electrical.cabling', 'category' => 'form_sections', 'default_value' => 'DC & AC Cabling Work'],
            ['key' => 'form_sections.installation_electrical.dcdb_acdb', 'category' => 'form_sections', 'default_value' => 'DCDB, ACDB & Protection Devices'],

            // Installation Commissioning
            ['key' => 'form_sections.installation_commissioning.banner', 'category' => 'form_sections', 'default_value' => 'Plant / System Installation & Commissioning'],
            ['key' => 'form_sections.installation_commissioning.pcu', 'category' => 'form_sections', 'default_value' => 'Power Conditioning Unit (PCU / Inverter)'],
            ['key' => 'form_sections.installation_commissioning.battery', 'category' => 'form_sections', 'default_value' => 'Battery Bank Installation'],
            ['key' => 'form_sections.installation_commissioning.checklist', 'category' => 'form_sections', 'default_value' => 'Works Completed & Pending Checklist'],

            // Site Inspection
            ['key' => 'form_sections.site_inspection.banner', 'category' => 'form_sections', 'default_value' => 'Site Survey Measurements & Technical Infrastructure'],
            ['key' => 'form_sections.site_inspection.contacts', 'category' => 'form_sections', 'default_value' => 'Site Contacts & Authorized Persons'],
            ['key' => 'form_sections.site_inspection.eb_meters', 'category' => 'form_sections', 'default_value' => 'EB Sanctioned Load, Meters & Consumption'],
            ['key' => 'form_sections.site_inspection.cabling_conduits', 'category' => 'form_sections', 'default_value' => 'Cabling & Conduit Piping Requirements'],
            ['key' => 'form_sections.site_inspection.earthing_rooftop', 'category' => 'form_sections', 'default_value' => 'Earthing, Rooms & Rooftop Logistics'],

            // Complaint Attending
            ['key' => 'form_sections.complaint_attending.banner', 'category' => 'form_sections', 'default_value' => 'Complaint Intake & Technical Rectification Details'],
            ['key' => 'form_sections.complaint_attending.fault_details', 'category' => 'form_sections', 'default_value' => 'Reported Fault / Breakdown Details'],
            ['key' => 'form_sections.complaint_attending.attended_work', 'category' => 'form_sections', 'default_value' => 'Attended Work & Spares Replaced'],
            ['key' => 'form_sections.complaint_attending.health_check', 'category' => 'form_sections', 'default_value' => '9-Point Complete Solar Plant Health Check'],

            // Daily Work Report
            ['key' => 'form_sections.daily_work_report.banner', 'category' => 'form_sections', 'default_value' => 'Daily Activities Log & Travel Expense Voucher'],
            ['key' => 'form_sections.daily_work_report.hourly_log', 'category' => 'form_sections', 'default_value' => 'Hourly Work Activity Log'],
            ['key' => 'form_sections.daily_work_report.conveyance_meals', 'category' => 'form_sections', 'default_value' => 'Conveyance & Meal Expenses'],
            ['key' => 'form_sections.daily_work_report.work_summary', 'category' => 'form_sections', 'default_value' => 'Day Work Summary'],

            // Customer Feedback
            ['key' => 'form_sections.customer_feedback.sec1', 'category' => 'form_sections', 'default_value' => '1. CUSTOMER & PROJECT DETAILS'],
            ['key' => 'form_sections.customer_feedback.sec2', 'category' => 'form_sections', 'default_value' => '2. YOUR EXPERIENCE'],
            ['key' => 'form_sections.customer_feedback.sec3', 'category' => 'form_sections', 'default_value' => '3. SOLAR SYSTEM FEEDBACK'],
            ['key' => 'form_sections.customer_feedback.sec4', 'category' => 'form_sections', 'default_value' => '4. SERVICE / COMPLAINT FEEDBACK'],
            ['key' => 'form_sections.customer_feedback.sec5', 'category' => 'form_sections', 'default_value' => '5. CUSTOMER COMMENTS & SUGGESTIONS'],
            ['key' => 'form_sections.customer_feedback.sec6', 'category' => 'form_sections', 'default_value' => '6. OVERALL RATING & RECOMMENDATION'],
            ['key' => 'form_sections.customer_feedback.sec7', 'category' => 'form_sections', 'default_value' => '7. CUSTOMER CONFIRMATION'],
            ['key' => 'form_sections.customer_feedback.office_use', 'category' => 'form_sections', 'default_value' => 'FOR OFFICE USE'],

            // 11. Login and Authentication Screens
            ['key' => 'auth.welcome_title', 'category' => 'auth_screens', 'default_value' => 'Welcome to Sun on Earth Solar Group'],
            ['key' => 'auth.login_subtitle', 'category' => 'auth_screens', 'default_value' => 'Sign in to access your field management workspace'],
            ['key' => 'auth.login_button', 'category' => 'auth_screens', 'default_value' => 'Sign In'],
            ['key' => 'auth.first_login_prompt', 'category' => 'auth_screens', 'default_value' => 'For security, you must change your temporary password before continuing.'],
            ['key' => 'auth.password_change_button', 'category' => 'auth_screens', 'default_value' => 'Update Password & Continue'],

            // 12. Mobile Interface Labels
            ['key' => 'mobile.home', 'category' => 'mobile_labels', 'default_value' => 'Home'],
            ['key' => 'mobile.jobs', 'category' => 'mobile_labels', 'default_value' => 'Jobs'],
            ['key' => 'mobile.timesheet', 'category' => 'mobile_labels', 'default_value' => 'Timesheet'],
            ['key' => 'mobile.reports', 'category' => 'mobile_labels', 'default_value' => 'Reports'],
            ['key' => 'mobile.profile', 'category' => 'mobile_labels', 'default_value' => 'Profile'],
            ['key' => 'mobile.offline_banner', 'category' => 'mobile_labels', 'default_value' => 'Offline mode. Draft changes are stored locally on your device.'],
        ];

        foreach ($contents as $data) {
            FrontendContent::firstOrCreate(
                [
                    'key' => $data['key'],
                    'company_id' => null,
                ],
                [
                    'category' => $data['category'],
                    'default_value' => $data['default_value'],
                    'published_value' => $data['default_value'],
                    'custom_value' => null,
                    'published_at' => now(),
                ]
            );
        }

        FrontendContentService::clearAllCaches();
    }
}
