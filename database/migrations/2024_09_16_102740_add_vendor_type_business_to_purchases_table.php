<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('vendor_type')->after('vendor_name')->nullable()->default(null);
            $table->string('vendor_business')->after('vendor_type')->nullable()->default(null);
        });
    }
};
