<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->text('recommendation_cost')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('recommendation_priorities')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('recommendation_needs_objectives')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('recommendation_circumstances')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('recommendation_other')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('alternative_summary')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('why_this_lender')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('client_additional_payments')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('client_settlement')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('customer_priorities_ratings')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('other_priorities')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('tmd_client_recommendation_reason_other')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->text('changing_circumstances_details')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable()->change();
        });
    }
};
