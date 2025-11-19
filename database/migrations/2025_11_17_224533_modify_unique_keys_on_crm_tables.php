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
            $table->dropForeign(['owning_broker_group_id']);

            $table->dropUnique(['owning_broker_group_id', 'email']);

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('organisations', function (Blueprint $table) {
            $table->dropForeign(['owning_broker_group_id']);

            $table->dropUnique(['owning_broker_group_id', 'legal_name']);
            $table->dropUnique(['owning_broker_group_id', 'phone']);

            $table
                ->foreign('owning_broker_group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unique(['owning_broker_group_id', 'acn']);
        });
    }
};
