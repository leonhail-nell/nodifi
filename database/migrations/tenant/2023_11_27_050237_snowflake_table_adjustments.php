<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('assisters', function (Blueprint $table) {
            $table->dropUnique('assisters_id_unique');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->dropUnique('groups_id_unique');
        });

        Schema::table('lenders', function (Blueprint $table) {
            $table->dropUnique('lenders_id_unique');
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->dropUnique('themes_id_unique');
        });
    }
};
