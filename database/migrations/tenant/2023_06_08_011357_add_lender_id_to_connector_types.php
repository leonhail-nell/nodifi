<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('connector_types', function (Blueprint $table) {
            $table
                ->foreignId('lender_id')
                ->nullable()
                ->default(null)
                ->after('id')
                ->constrained('lenders');
        });
    }
};
