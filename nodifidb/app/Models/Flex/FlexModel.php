<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FlexModel extends Model
{
    const PREFIX = 'flx';

    protected $modelPath = 'App\Models\Flex';
    protected $table;

    public function __construct(array $attributes = []) {
        parent::__construct($attributes);
        
        $this->table = str_replace('{prefix}', $this->prefix(), $this->table);
    }

    protected function prefix() {
        return self::PREFIX . $this->getVersion() . '_';
    }

    private function getVersion() {
        // have a new table that stores all the current configs of the tenant. e.g. flx table version
        // return DB::table('config')->where()->first()->flx_version;
        // temp
        return 1;
    }

}
