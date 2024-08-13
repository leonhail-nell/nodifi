<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('sf1_cases', 'subs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('subs', 'sf1_cases');
    }
};
