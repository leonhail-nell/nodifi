<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('commissions', 'financial_logs');

        Schema::table('financial_logs', function (Blueprint $table) {
            $table->dropColumn(['managed_by', 'partner_split_percentage', 'partner_split_value']);
        });
    }
};
