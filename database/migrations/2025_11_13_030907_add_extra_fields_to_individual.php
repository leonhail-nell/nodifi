<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('individuals', function (Blueprint $table) {
            $table
                ->boolean('is_sole_trader')
                ->after('owning_broker_group_id')
                ->default(false);

            $table
                ->unsignedBigInteger('residential_address_id')
                ->nullable()
                ->after('is_sole_trader');

            $table
                ->unsignedBigInteger('postal_address_id')
                ->nullable()
                ->after('residential_address_id');

            $table
                ->foreign('postal_address_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->foreign('residential_address_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->string('abn')
                ->nullable()
                ->after('date_of_birth');

            $table
                ->string('legal_entity_name')
                ->nullable()
                ->after('abn');

            $table
                ->string('business_name')
                ->nullable()
                ->after('legal_entity_name');

            $table
                ->unsignedBigInteger('primary_business_location_id')
                ->nullable()
                ->after('business_name');

            $table
                ->foreign('primary_business_location_id')
                ->references('id')
                ->on('addresses')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table
                ->string('website')
                ->nullable()
                ->after('primary_business_location_id');

            $table
                ->date('abn_registration_date')
                ->nullable()
                ->after('website');

            $table
                ->date('gst_registration_date')
                ->nullable()
                ->after('abn_registration_date');

            $table
                ->text('business_background')
                ->nullable()
                ->after('gst_registration_date');

            $table
                ->string('introducer_agreement_type')
                ->nullable()
                ->after('business_background');

            $table
                ->string('introducer_category')
                ->nullable()
                ->after('introducer_agreement_type');

            $table
                ->string('introducer_other_category')
                ->nullable()
                ->after('introducer_category');

            $table
                ->string('introducer_primary_email')
                ->nullable()
                ->after('introducer_other_category');

            $table
                ->string('introducer_secondary_email')
                ->nullable()
                ->after('introducer_primary_email');

            $table
                ->string('introducer_bank_account_name')
                ->nullable()
                ->after('introducer_secondary_email');

            $table
                ->string('introducer_bank_account_bsb')
                ->nullable()
                ->after('introducer_bank_account_name');

            $table
                ->string('introducer_bank_account_number')
                ->nullable()
                ->after('introducer_bank_account_bsb');

            $table
                ->timestampTz('archived_at')
                ->nullable()
                ->after('introducer_bank_account_number');
        });
    }
};
