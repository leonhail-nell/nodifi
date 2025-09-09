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
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('purchase_known')->after('kind_id')->nullable();
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->string('residential_category')->after('residential_situation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['purchase_known']);
        });

        Schema::table('occupancies', function (Blueprint $table) {
            $table->dropColumn(['residential_category']);
        });
    }
};
