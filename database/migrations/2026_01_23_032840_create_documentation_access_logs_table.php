<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('documentation_access_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('documentation_access_key_id');
            $table->unsignedBigInteger('group_id');
            $table->string('accessible_groups');
            $table->string('ip_address', 45);
            $table->text('user_agent');
            $table->timestampTz('created_at');

            $table
                ->foreign('documentation_access_key_id')
                ->references('id')
                ->on('documentation_access_keys')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('group_id')
                ->references('id')
                ->on('groups')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->index(['group_id', 'created_at']);
            $table->index('created_at');
        });
    }
};
