<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->string('description')->nullable()->change();
            $table->string('supplier_name')->nullable()->change();
            $table->string('supplier_reference')->nullable()->change();
            $table->string('type')->nullable()->change();
            $table->double('expected_value_ex_gst', 10)->nullable()->change();
            $table->dateTime('date_paid')->nullable()->change();
            $table->double('paid_value_inc_gst', 10)->nullable()->change();
            $table->double('variance_inc_gst', 10)->nullable()->change();
            $table->string('created_by')->nullable()->change();
            $table->dateTime('created_date')->nullable()->change();
            $table->string('last_updated_by')->nullable()->change();
            $table->dateTime('last_updated_date')->nullable()->change();
            $table->dateTime('exported_date')->nullable()->change();
            $table->string('external_reference')->nullable()->change();
            $table->string('managed_by')->nullable()->change();
            $table->integer('partner_split_percentage')->nullable()->change();
            $table->double('partner_split_value', 10)->nullable()->change();
        });
    }
};
