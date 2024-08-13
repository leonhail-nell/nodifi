<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->date('build_date')->nullable()->after('vendor_phone');
            $table->date('compliance_date')->nullable()->after('build_date');
        });
    }
};
