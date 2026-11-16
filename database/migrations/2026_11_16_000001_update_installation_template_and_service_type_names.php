<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update service types with re-ordered Part 1, 2, 3 nomenclature
        if (Schema::hasTable('service_types')) {
            DB::table('service_types')->where('code', 'installation_commissioning')->update([
                'name' => 'Installation Part 1: PCU & Commissioning',
                'description' => 'Inverter/PCU electrical parameters, battery bank/stands, synchronized power-on, and plant commissioning',
            ]);
            DB::table('service_types')->where('code', 'installation_structure')->update([
                'name' => 'Installation Part 2: System Installation & Commissioning',
                'description' => 'Modules delivery, structure installation, row/string mounting, and wind safety fixing',
            ]);
            DB::table('service_types')->where('code', 'installation_electrical')->update([
                'name' => 'Installation Part 3: Electrical & Commissioning',
                'description' => 'Earthing pits, string wiring, AJB configuration, DCDB, ACDB, and cable routing',
            ]);
        }

        // Update report templates with re-ordered Part 1, 2, 3 nomenclature
        if (Schema::hasTable('report_templates')) {
            DB::table('report_templates')->where('slug', 'installation_commissioning')->update([
                'name' => 'Installation Part 1: PCU & Commissioning',
            ]);
            DB::table('report_templates')->where('slug', 'installation_structure')->update([
                'name' => 'Installation Part 2: System Installation & Commissioning',
            ]);
            DB::table('report_templates')->where('slug', 'installation_electrical')->update([
                'name' => 'Installation Part 3: Electrical & Commissioning',
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('service_types')) {
            DB::table('service_types')->where('code', 'installation_commissioning')->update([
                'name' => 'Installation & Commissioning',
            ]);
            DB::table('service_types')->where('code', 'installation_structure')->update([
                'name' => 'Installation: Structure & Module Mounting',
            ]);
            DB::table('service_types')->where('code', 'installation_electrical')->update([
                'name' => 'Installation: Electrical & Cabling',
            ]);
        }

        if (Schema::hasTable('report_templates')) {
            DB::table('report_templates')->where('slug', 'installation_commissioning')->update([
                'name' => 'Installation & Commissioning',
            ]);
            DB::table('report_templates')->where('slug', 'installation_structure')->update([
                'name' => 'Installation: Structure & Module Mounting',
            ]);
            DB::table('report_templates')->where('slug', 'installation_electrical')->update([
                'name' => 'Installation: Electrical & Cabling',
            ]);
        }
    }
};
