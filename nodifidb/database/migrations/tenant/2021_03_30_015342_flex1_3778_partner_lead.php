<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Flex13778PartnerLead extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('leads', function(Blueprint $table) {
            $table->string('person_1_address_1_street_number', 40)->after('person_1_other_phone')->nullable();
            $table->string('person_1_address_1_street_name')->after('person_1_address_1_street_number')->nullable();
            $table->string('person_1_address_1_street_type', 50)->after('person_1_address_1_street_name')->nullable();
            $table->string('person_1_address_1_suburb', 80)->after('person_1_address_1_street_type')->nullable();
            $table->string('person_1_address_1_state')->after('person_1_address_1_suburb')->nullable();
            $table->string('person_1_address_1_postcode', 20)->after('person_1_address_1_state')->nullable();
            $table->string('person_1_address_1_country')->after('person_1_address_1_postcode')->nullable();
            $table->string('person_1_parent_part_kind_id', 30)->after('person_1_address_1_country')->nullable();

            $table->decimal('purchase_1_purchase_price', 7, 2)->after('business_1_gst_registered')->nullable();
            $table->string('purchase_1_nvic', 50)->after('purchase_1_purchase_price')->nullable();
            $table->string('purchase_1_year_of_manufacture', 4)->after('purchase_1_nvic')->nullable();
            $table->string('purchase_1_make')->after('purchase_1_year_of_manufacture')->nullable();
            $table->string('purchase_1_model', 200)->after('purchase_1_make')->nullable();
            $table->string('purchase_1_variant', 128)->after('purchase_1_model')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('leads', function(Blueprint $table)
        {
            $table->dropColumn([
                'person_1_address_1_street_number',
                'person_1_address_1_street_name',
                'person_1_address_1_street_type',
                'person_1_address_1_suburb',
                'person_1_address_1_state',
                'person_1_address_1_postcode',
                'person_1_address_1_country',
                'person_1_parent_part_kind_id',
                'purchase_1_purchase_price',
                'purchase_1_nvic',
                'purchase_1_year_of_manufacture',
                'purchase_1_make',
                'purchase_1_model',
                'purchase_1_variant',
            ]);
        });
    }
}
