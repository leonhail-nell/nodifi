<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FlexModel extends Model
{
    const PREFIX = 'flx';

    protected $modelPath = 'App\Models\Flex';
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
        return self::PREFIX . $this->getVersion() . '_';
    }

    // * Default to 1. As per agreement, new table versions will use new models
    private function getVersion() {
        return 1;
    }

}
