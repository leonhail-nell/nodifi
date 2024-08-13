<?php

declare(strict_types=1);

use App\Models\Application\Calculator;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('calculatables', function (Blueprint $table) {
            $table->unsignedBigInteger('calculator_id');
            $table->morphs('calculatable');
        });

        $this->migrateExisting();

        Schema::table('calculators', function (Blueprint $table) {
            $table->dropForeign('calculators_person_id_foreign');
            $table->dropForeign('calculators_business_id_foreign');

            $table->dropColumn('business_id', 'person_id');
        });
    }

    protected function migrateExisting(): void
    {
        Calculator::query()
            ->whereNotNull('person_id')
            ->orWhereNotNull('business_id')
            ->each(function (Calculator $calculator) {
                $calculator->businesses()->attach($calculator->business_id);
                $calculator->people()->attach($calculator->person_id);

                $calculator->save();
            });
    }
};
