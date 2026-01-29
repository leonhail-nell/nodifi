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
            $table->dropForeign(['application_id']);
            $table->dropForeign(['organisation_id']);
            $table->dropForeign(['individual_id']);

            $table->dropColumn(['application_id', 'organisation_id', 'individual_id']);

            $table->boolean('is_scratchpad')->default(false)->after('public');
            $table->index(['noteable_id', 'noteable_type', 'is_scratchpad']);
        });
    }
};
