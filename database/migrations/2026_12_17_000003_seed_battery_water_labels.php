<?php

use Database\Seeders\FrontendContentSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new FrontendContentSeeder())->run();
    }

    public function down(): void
    {
        // Keep CMS customization data intact
    }
};
