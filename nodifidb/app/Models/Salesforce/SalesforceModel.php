<?php

namespace App\Models\Salesforce;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SalesforceModel extends Model
{
    const PREFIX = 'sf';

    protected $modelPath = 'App\Models\Salesforce';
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
