<?php

use Illuminate\Database\Seeder;

use App\Models\Application\QuoteSetting;
use Webpatser\Uuid\Uuid;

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
            $qs->guid = (string) Uuid::generate(4);

            $qs->save();
        }

        return;
    }
}
