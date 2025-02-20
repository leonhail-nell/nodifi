<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('concerns');
            $table->string('business_1_name')->nullable()->after('concerns');

            $table->string('utm_source')->nullable()->after('concerns');
            $table->string('utm_medium')->nullable()->after('concerns');
            $table->string('utm_campaign')->nullable()->after('concerns');
            $table->string('utm_term')->nullable()->after('concerns');
            $table->string('utm_content')->nullable()->after('concerns');

            $table->string('introducer_first_name')->nullable()->after('concerns');
            $table->string('introducer_last_name')->nullable()->after('concerns');
            $table->string('introducer_email')->nullable()->after('concerns');
            $table->string('introducer_phone')->nullable()->after('concerns');
            $table->string('introducer_business_name')->nullable()->after('concerns');
            $table->string('introducer_business_abn')->nullable()->after('concerns');
        });
    }
};
