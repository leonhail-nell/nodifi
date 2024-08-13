<?php

use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('privacy_disclosures', function (Blueprint $table) {
            $table->foreignIdFor(Application::class)->after('id');
            $table->string('status')->default(PrivacyDisclosureStatus::Current->name)->after('document_id')->index();

            $table->date('expires_at')->nullable()->default(null)->after('expired_at')->index();
            $table->dropColumn('expired_at');
        });
    }
};
