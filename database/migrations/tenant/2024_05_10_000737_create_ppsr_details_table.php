<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('ppsr_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('equifax_report_id');
            $table->string('registration_number')->nullable()->default(null);
            $table->string('search_number')->nullable()->default(null);
            $table->string('search_certificate_number')->nullable()->default(null);
            $table->string('description')->nullable()->default(null);
            $table->string('file_path')->nullable()->default(null);
            $table->string('file_size')->nullable()->default(null);
            $table->datetimes();

            $table->foreign('equifax_report_id')->references('id')->on('equifax_reports')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }
};
