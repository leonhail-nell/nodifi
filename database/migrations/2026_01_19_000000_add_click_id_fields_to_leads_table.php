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
            $table->string('gclid')->nullable()->after('utm_content');
            $table->string('fbclid')->nullable()->after('gclid');
            $table->string('msclkid')->nullable()->after('fbclid');
            $table->string('li_fat_id')->nullable()->after('msclkid');
        });
    }
};
