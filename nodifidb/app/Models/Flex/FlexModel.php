<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FlexModel extends Model
{
    protected $modelPath = 'App\Models\Flex';
    protected $prefix;

    public function __construct() {
        $this->prefix = "flx{$this->getVersion()}_";
    }

    private function getVersion() {
        // have a new table that stores all the current configs of the tenant. e.g. flx table version
        // return DB::table('config')->where()->first()->flx_version;
        // temp
        return 1;
    }

}
