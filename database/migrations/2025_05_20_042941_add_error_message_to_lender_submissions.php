<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('lender_submissions', function (Blueprint $table) {
            $table->text('failure_reason')->nullable()->after('external_data');
        });
    }
};
