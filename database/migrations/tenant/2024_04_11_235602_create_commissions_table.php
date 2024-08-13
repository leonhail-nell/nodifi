<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->unique();
            $table->unsignedBigInteger('application_id');
            $table->string('kind_id');
            $table->string('description');
            $table->string('supplier_name');
            $table->string('supplier_reference');
            $table->string('type');
            $table->double('expected_value_ex_gst', 10);
            $table->dateTime('date_paid');
            $table->double('paid_value_inc_gst', 10);
            $table->double('variance_inc_gst', 10);
            $table->string('created_by');
            $table->dateTime('created_date');
            $table->string('last_updated_by');
            $table->dateTime('last_updated_date');
            $table->dateTime('exported_date');
            $table->string('external_reference');
            $table->string('managed_by');
            $table->integer('partner_split_percentage');
            $table->double('partner_split_value', 10);
            $table->timestamps();

            $table->foreign('kind_id')->references('id')->on('kinds');
            $table->foreign('application_id')->references('id')->on('applications');
        });
    }
};
