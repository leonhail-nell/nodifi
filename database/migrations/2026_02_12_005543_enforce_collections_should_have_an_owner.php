<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->dropForeign('collections_owning_user_id_foreign');

            $table
                ->unsignedBigInteger('owning_user_id')
                ->nullable(false)
                ->change();

            $table
                ->foreign('owning_user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
