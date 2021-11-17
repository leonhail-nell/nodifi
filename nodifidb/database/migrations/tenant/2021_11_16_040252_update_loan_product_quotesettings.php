<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateLoanProductQuotesettings extends Migration
{
    private $replaceRecords = [
                            'Consumer Secured' => 'Consumer Asset',
                            'Commercial Secured' => 'Commercial Asset',
                        ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $idUpdated = [];
        foreach($this->replaceRecords  as $from => $to) {
            // lets get all the records affected
            $ids = DB::table('quote_settings')->where('loan_product', $from)->get()->pluck('id');
            DB::table('quote_settings')->whereIn('id',  $ids)->update(['loan_product' => $to]);
            $idUpdated[str_replace(' ', '_', $from)] = $ids;
        }
        // lets store for rollback purpose
        $this->storeQuoteSettings($idUpdated);

    }

    /**
     * Store updated ids in specific folder incase
     * we need to rollback the data
     */
    private function storeQuoteSettings($ids = [], $read = FALSE) {
        $filename = DB::connection()->getDatabaseName(). '.json';
        if (!$read) {
            $content = json_encode($ids);
            Storage::disk('quotesettings')->put($filename,  $content);
            return;
        }

        $content = Storage::disk('quotesettings')->get($filename);
        return json_decode($content, true);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $revertArr = array_flip($this->replaceRecords);
        $recs = $this->storeQuoteSettings(null, TRUE);
        foreach($revertArr  as $from => $to) {
            DB::table('quote_settings')->whereIn('id',  $recs[str_replace(' ', '_', $to)])->update(['loan_product' => $to]);
        }
    }
}
