<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::drop('splits');

        Schema::table('financial_logs', function (Blueprint $table) {
            $table->dropForeign('commissions_kind_id_foreign');

            $table
                ->string('kind_id')
                ->charset('utf8mb4')
                ->collation('utf8mb4_unicode_ci')
                ->change();
        });

        Schema::table('kinds', function (Blueprint $table) {
            $table
                ->string('id')
                ->charset('utf8mb4')
                ->collation('utf8mb4_unicode_ci')
                ->change();
        });

        Schema::table('financial_logs', function (Blueprint $table) {
            $table
                ->foreign('kind_id')
                ->references('id')
                ->on('kinds');
        });
    }
};
