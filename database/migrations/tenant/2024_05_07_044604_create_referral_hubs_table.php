<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('referral_hubs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained();
            $table->text('name');
            $table->text('logo_path')->nullable();
            $table->json('loan_types');
            $table->text('description');
            $table->string('availability')->default('closed');
            $table->datetimes();
            $table->softDeletesDatetime();
        });
    }
};
