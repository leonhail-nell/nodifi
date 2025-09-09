<?php

declare(strict_types=1);

use App\Enums\CreditLicenseSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('groups', function (Blueprint $table) {
            $table
                ->string('credit_license_source')
                ->default(CreditLicenseSource::Default->value);
        });
    }
};
