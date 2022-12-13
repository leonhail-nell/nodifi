<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAssetBrokerFieldInQuoteSettings extends Migration
{
    public function up()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('asset_broker')->after('customer_discount_rate')->nullable()->change();
        });
    }
}
