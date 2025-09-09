<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('role_role', function (Blueprint $table) {
            $table->string('assigner_role_id');
            $table->string('assignee_role_id');

            // foreign keys
            $table->foreign('assigner_role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('assignee_role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_role');
    }
};
