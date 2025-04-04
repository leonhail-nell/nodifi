<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('selfco_base_rates', function (Blueprint $table) {
            $table->dropColumn(['max_term', 'max_lend']);
            $table->renameColumn('sub_category', 'naf_range')->nullable();
            $table->string('asset_type')->after('category')->change();
        });
    }
};
