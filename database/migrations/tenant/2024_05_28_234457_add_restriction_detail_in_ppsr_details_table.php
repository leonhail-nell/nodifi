<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('ppsr_details', function (Blueprint $table) {
            $table->text('restriction_detail')->nullable()->default(null)->after('file_size');
        });
    }
};
