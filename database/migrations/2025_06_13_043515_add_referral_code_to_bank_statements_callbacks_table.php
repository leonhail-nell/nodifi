<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('bank_statement_callbacks', function (Blueprint $table) {
            $table
                ->string('referral_code')
                ->default('')
                ->after('bank_statement_request_id');
        });
    }
};
