<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')
                ->after('preferred_name')
                ->nullable()
                ->virtualAs("
                    CASE 
                        WHEN preferred_name IS NOT NULL AND preferred_name != '' THEN preferred_name
                        WHEN first_name IS NOT NULL AND first_name != '' AND (last_name IS NULL OR last_name = '') THEN first_name
                        WHEN last_name IS NOT NULL AND last_name != '' AND(first_name IS NULL OR first_name = '') THEN last_name
                        WHEN first_name IS NOT NULL AND last_name IS NOT NULL AND first_name != '' AND last_name != '' THEN TRIM(CONCAT(first_name, ' ', last_name))
                        ELSE username
                    END");
        });
    }
};
