<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('bank_statement_requests', function (Blueprint $table) {
            $table->boolean('via_sms')->default(false)->after('is_revoked');
        });
    }
};
