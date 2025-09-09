<?php

use App\Models\Application\Person;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Person::class);
            $table->string('url')->nullable();
            $table->datetime('sent_at')->nullable();
            $table->datetime('signed_at')->nullable();
            $table->datetimes();
        });
    }
};
