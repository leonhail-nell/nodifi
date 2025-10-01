<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_knowledge_base_changes', function (Blueprint $table) {
            $table->string('source')
                ->nullable()
                ->after('lender');
        });

        Schema::table('insights_knowledge_base_documents', function (Blueprint $table) {
            $table->string('source')
                ->nullable()
                ->after('lender');
        });
    }
};
