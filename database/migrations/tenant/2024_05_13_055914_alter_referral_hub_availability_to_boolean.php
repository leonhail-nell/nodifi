<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('referral_hubs', function (Blueprint $table) {
            $table->boolean('available')->default(false);
        });

        DB::table('referral_hubs')
            ->where('availability', 'Open')
            ->update([
                'available' => true,
            ]);

        Schema::table('referral_hubs', function (Blueprint $table) {
            $table->dropColumn('availability');
        });
    }
};
