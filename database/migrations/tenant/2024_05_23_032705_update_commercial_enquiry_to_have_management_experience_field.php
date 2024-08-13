<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('commercial_enquiries', function (Blueprint $table) {
            $table->text('management_experience')->nullable()->default(null)->after('business_strategy');
        });
    }
};
