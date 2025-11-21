<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('people', function (Blueprint $table) {
            $table
                ->boolean('is_sole_trader')
                ->default(false)
                ->after('visa');

            $table
                ->unsignedBigInteger('primary_business_location_id')
                ->nullable()
                ->after('is_sole_trader');

            $table
                ->foreign('primary_business_location_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->string('abn')
                ->nullable()
                ->after('primary_business_location_id');

            $table
                ->date('abn_registration_date')
                ->nullable()
                ->after('abn');

            $table
                ->date('gst_registration_date')
                ->nullable()
                ->after('abn_registration_date');

            $table
                ->string('anzsic_code')
                ->nullable()
                ->after('gst_registration_date');
        });
    }
};
