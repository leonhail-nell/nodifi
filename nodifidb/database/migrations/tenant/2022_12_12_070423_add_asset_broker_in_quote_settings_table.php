<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAssetBrokerInQuoteSettingsTable extends Migration
{
    public function up()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->boolean('asset_broker')->default(false)->after('customer_discount_rate');
        });
    }
}
