<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Mengaktifkan ekstensi PostGIS di PostgreSQL
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis;');
    }

    public function down(): void
    {
        DB::statement('DROP EXTENSION IF NOT EXISTS postgis;');
    }
};