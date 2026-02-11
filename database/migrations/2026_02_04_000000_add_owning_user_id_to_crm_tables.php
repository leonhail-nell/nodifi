<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('individuals', function (Blueprint $table) {
            $table->unsignedBigInteger('owning_user_id')
                ->nullable()
                ->after('owning_broker_group_id');

            $table->foreign('owning_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->unsignedBigInteger('owning_user_id')
                ->nullable()
                ->after('owning_broker_group_id');

            $table->foreign('owning_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->unsignedBigInteger('owning_user_id')
                ->nullable()
                ->after('owning_broker_group_id');

            $table->foreign('owning_user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }
};
