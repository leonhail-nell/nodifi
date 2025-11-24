<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('organisations', function (Blueprint $table) {
            $table
                ->unsignedBigInteger('primary_business_location_id')
                ->nullable()
                ->after('kind_id');

            $table
                ->string('trust_type')
                ->after('kind_id')
                ->nullable();

            $table
                ->date('abn_registration_date')
                ->nullable()
                ->after('business_name');

            $table
                ->date('gst_registration_date')
                ->nullable()
                ->after('business_name');

            $table
                ->text('business_background')
                ->nullable()
                ->after('business_name');

            $table
                ->string('website')
                ->after('phone')
                ->nullable();

            $table
                ->string('introducer_bank_account_name')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_bank_account_number')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_bank_account_bsb')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_primary_email')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_secondary_email')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_agreement_type')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_category')
                ->nullable()
                ->after('acn');

            $table
                ->string('introducer_other_category')
                ->nullable()
                ->after('acn');

            $table
                ->timestampTz('archived_at')
                ->nullable()
                ->before('created_at');

            $table
                ->foreign('primary_business_location_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
