<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('referral_hub_agreements', function (Blueprint $table) {
            $table->text('document_path')
                ->nullable()
                ->after('rendered_terms');
        });
    }
};
