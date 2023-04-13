<?php

namespace Database\Seeders;

use App\Models\Application\QuoteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class QuoteSettingsGuidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->setGuid($this->getNoGuidQuoteSettings());
    }

    public function getNoGuidQuoteSettings()
    {
        return QuoteSetting::where('guid', null)->get();
    }

    public static function setGuid($qsArr)
    {
        foreach ($qsArr as $qs) {
            $qs->guid = (string) Str::uuid();

            $qs->save();
        }
    }
}
