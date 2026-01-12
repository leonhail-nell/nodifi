<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table
                ->text('content')
                ->charset('utf8mb4')
                ->collation('utf8mb4_unicode_ci')
                ->nullable()
                ->change();

            $table
                ->unsignedBigInteger('application_id')
                ->nullable()
                ->change();

            $table
                ->unsignedBigInteger('organisation_id')
                ->after('application_id')
                ->nullable();

            $table
                ->unsignedBigInteger('individual_id')
                ->after('organisation_id')
                ->nullable();

            $table
                ->unsignedBigInteger('updated_by_id')
                ->after('created_by_id')
                ->nullable();

            $table
                ->foreign('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('organisation_id')
                ->references('id')
                ->on('organisations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table
                ->foreign('updated_by_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }
};
