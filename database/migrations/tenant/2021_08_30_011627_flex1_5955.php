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
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('guid', 64)->after('id')->nullable();
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->longText('results')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropColumn(['guid']);
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->text('results')->change();
        });
    }
};
