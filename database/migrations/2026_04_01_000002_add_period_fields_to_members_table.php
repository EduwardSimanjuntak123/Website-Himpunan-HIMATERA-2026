<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // This migration is now handled in create_organization_tables
        // Kept for backwards compatibility
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is now handled in create_organization_tables
    }
};
