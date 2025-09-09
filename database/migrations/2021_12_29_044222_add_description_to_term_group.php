<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('terms', function (Blueprint $table) {
            $table->string('description')->after('id')->nullable();
            $table->string('slug')->after('id')->nullable();
        });

        Schema::table('term_groups', function (Blueprint $table) {
            $table->string('description')->after('slug')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('term_group', function (Blueprint $table) {
            $table->dropColumn(['description']);
        });
        Schema::table('terms', function (Blueprint $table) {
            $table->dropColumn(['description']);
            $table->dropColumn(['slug']);
        });
    }
};
