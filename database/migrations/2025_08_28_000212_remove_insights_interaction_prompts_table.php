<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('insights_interactions', function (Blueprint $table) {
            $table->dropForeign('insights_interaction_to_insights_interaction_prompts');
            $table->dropColumn('insights_interaction_prompt_id');
        });

        Schema::dropIfExists('insights_interaction_prompts');
    }
};
