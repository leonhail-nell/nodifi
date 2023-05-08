<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private $prefix = 'flx1_';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table("{$this->prefix}flow_statuses", function (Blueprint $table) {
            $table->tinyInteger('submitted')->after('current_step')->default('0');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
