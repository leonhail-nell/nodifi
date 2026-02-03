<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('individual_user', function (Blueprint $table) {
            $table->unsignedBigInteger('individual_id');
            $table->unsignedBigInteger('user_id');
            $table->timestampsTz();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
