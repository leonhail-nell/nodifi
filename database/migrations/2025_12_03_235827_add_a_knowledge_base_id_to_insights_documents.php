<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_knowledge_base_documents', function (Blueprint $table) {
            $table
                ->string('knowledge_base_id')
                ->default('')
                ->after('hash_id');

            $table->dropPrimary();

            $table->primary(['hash_id', 'knowledge_base_id']);
        });
    }
};
