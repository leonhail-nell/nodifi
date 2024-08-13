<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('flix1_listeners');
        Schema::dropIfExists('lender_submissions_clone');
        Schema::dropIfExists('lender_subs');
    }
};
