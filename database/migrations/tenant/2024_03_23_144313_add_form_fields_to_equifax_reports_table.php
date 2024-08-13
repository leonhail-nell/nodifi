<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('equifax_reports', function (Blueprint $table) {
            $table->after('response', function (Blueprint $table) {
                $table->string('score_seeker_report_type')->nullable();
                $table->string('account_type')->nullable();
                $table->string('enquiry_amount')->nullable();
                $table->string('file_number')->nullable();
                $table->string('permission_type')->nullable();
            });
        });
    }
};
