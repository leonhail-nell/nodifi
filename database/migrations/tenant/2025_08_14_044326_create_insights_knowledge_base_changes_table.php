<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('insights_knowledge_base_changes', function (Blueprint $table) {
            $table->string('hash_id')->primary();
            $table->text('lender')->nullable();
            $table->text('applicant_type')->nullable();
            $table->text('loan_type')->nullable();
            $table->text('classification')->nullable();
            $table->text('industry')->nullable();
            $table->text('name')->nullable();
            $table->text('type')->nullable();
            $table->text('label')->nullable();
            $table->text('summary')->nullable();
        });

        Schema::create('insights_knowledge_base_documents', function (Blueprint $table) {
            $table->string('hash_id')->primary();
            $table->text('lender')->nullable();
            $table->text('applicant_type')->nullable();
            $table->text('loan_type')->nullable();
            $table->text('classification')->nullable();
            $table->text('industry')->nullable();
            $table->text('type')->nullable();
            $table->text('content')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }
};
