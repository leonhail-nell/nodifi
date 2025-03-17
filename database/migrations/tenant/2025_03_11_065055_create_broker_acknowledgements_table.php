<?php

declare(strict_types=1);

use App\Enums\BrokerAcknowledgementStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('broker_acknowledgements', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Application::class);
            $table->foreignIdFor(Person::class);
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email');
            $table->string('document_id')->default(null)->nullable();
            $table->string('status')->default(BrokerAcknowledgementStatus::Current->name);
            $table->string('url')->nullable();
            $table->datetime('sent_at')->nullable();
            $table->datetime('signed_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
};
