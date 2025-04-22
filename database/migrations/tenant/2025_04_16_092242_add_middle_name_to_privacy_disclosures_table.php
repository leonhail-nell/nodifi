<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->string('middle_name')->nullable()->after('first_name');
        });
    }
};
