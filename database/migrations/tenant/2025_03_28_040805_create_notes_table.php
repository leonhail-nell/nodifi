<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('created_by_id')->constrained('users');
            $table->foreignId('application_id')->constrained('applications');
            $table->boolean('public')->default(false);
            $table->text('content')->nullable();
            $table->softDeletesTz();
            $table->timestampsTz();
        });
    }
};
