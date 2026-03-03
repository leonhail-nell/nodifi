<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('autograb_api_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('type');
            $table->json('request_data');
            $table->json('response_data');
            $table->timestampsTz();

            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users');

            $table->index(['type', 'user_id', 'created_at']);
        });
    }
};
