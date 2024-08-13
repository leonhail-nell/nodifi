<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->string('mobile_number');
            $table->text('message');
            $table->string('status');
            $table->string('external_id')->nullable()->default(null);
            $table->string('sms_from_name')->nullable()->default(null);
            $table->dateTime('delivered_on')->nullable()->default(null);
            $table->datetimes();

            $table->foreignId('application_id')->constrained();
            $table->foreignId('recipient_id')->nullable()->default(null)->constrained('people');
        });

        Schema::table('groups', function (Blueprint $table) {
            $table->string('sms_from_name')->nullable()->default(null)->after('mycrm_id');
        });
    }
};
