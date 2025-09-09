<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table
                ->string('personal_loan_reason_other')
                ->after('personal_loan_reason')
                ->nullable();
        });
    }
};
