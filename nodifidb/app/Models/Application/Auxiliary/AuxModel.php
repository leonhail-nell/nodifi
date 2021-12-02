<?php

namespace App\Models\Application\Auxiliary;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AuxModel extends Model
{
    const PREFIX = 'aux';

    protected $modelPath = 'App\Models\Application\Auxiliary';
    protected $table;
    protected $casts;

    public function __construct(array $attributes = []) {
        parent::__construct($attributes);

        $this->table = str_replace('{prefix}', $this->prefix(), $this->table);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    protected function prefix() {
        return self::PREFIX . '_';
    }

}
