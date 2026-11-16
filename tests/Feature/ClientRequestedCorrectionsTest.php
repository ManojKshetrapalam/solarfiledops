<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Report;
use App\Models\ReportTemplate;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientRequestedCorrectionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_can_assign_technician_to_multiple_companies(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $this->actingAs($admin);

        $companies = Company::take(2)->get();
        $this->assertCount(2, $companies);

        // Create an employee assigned to both companies
        $response = $this->post(route('admin.employees.store'), [
            'name' => 'Multi Company Tech',
            'email' => 'multitech@sunonearth.in',
            'phone' => '+91 91111 22222',
            'employee_code' => 'TECH-MULTI-1',
            'designation' => 'Senior Solar Technician',
            'role' => 'engineer',
            'password' => 'TechPass@123',
            'company_ids' => [$companies[0]->id, $companies[1]->id],
        ]);

        $response->assertRedirect(route('admin.employees.index'));
        $tech = User::where('email', 'multitech@sunonearth.in')->firstOrFail();

        // Verify multi-company pivot attachment
        $this->assertCount(2, $tech->companies);
        $this->assertTrue($tech->companies->contains('id', $companies[0]->id));
        $this->assertTrue($tech->companies->contains('id', $companies[1]->id));
    }

    public function test_customer_classification_can_be_stored_and_filtered(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $this->actingAs($admin);

        $company = Company::first();

        // Create customer with classification 'institutions'
        $response = $this->post(route('admin.customers.store'), [
            'company_id' => $company->id,
            'name' => 'National Solar Institute',
            'customer_type' => 'institutions',
            'contact_person' => 'Dr. Sharma',
            'phone' => '+91 98888 77777',
            'email' => 'info@nsi.org',
            'address' => 'Knowledge Park, Campus 2',
        ]);

        $response->assertRedirect(route('admin.customers.index'));
        $customer = Customer::where('name', 'National Solar Institute')->firstOrFail();
        $this->assertEquals('institutions', $customer->customer_type);

        // Test filtering by customer_type
        $filterResp = $this->get(route('admin.customers.index', ['customer_type' => 'institutions']));
        $filterResp->assertOk();
        $filterResp->assertSee('National Solar Institute');
    }

    public function test_reports_show_prominent_type_badges_in_index(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $this->actingAs($admin);

        $company = Company::first();
        $engineer = User::where('role', 'engineer')->first();
        $template = ReportTemplate::where('slug', 'daily_work_report')->first();

        $report = Report::create([
            'report_number' => 'SOE-DWR-0001',
            'company_id' => $company->id,
            'engineer_id' => $engineer->id,
            'template_id' => $template->id,
            'status' => 'submitted',
            'current_step' => 1,
            'submitted_at' => now(),
        ]);

        $response = $this->get(route('admin.reports.index'));
        $response->assertOk();
        $response->assertSee($report->type_display_name, false);
    }
}
