<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('introducer_group_id')
                ->nullable()
                ->after('owning_broker_group_id');

            $table
                ->foreign('introducer_group_id')
                ->references('id')
                ->on('groups')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('user_settings', function (Blueprint $table) {
            $table
                ->string('introducer_email')
                ->nullable()
                ->after('introducer_support');

            $table
                ->string('introducer_phone')
                ->nullable()
                ->after('introducer_email');
        });
    }
};
