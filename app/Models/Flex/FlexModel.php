<?php

namespace App\Models\Flex;

use App\Models\Model;

abstract class FlexModel extends Model
{
    const PREFIX = 'flx';

    protected $table;

    protected $casts;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = str_replace('{prefix}', $this->prefix(), $this->table);
    }

    public function getCasts()
    {
        return $this->casts;
    }

    protected function prefix(?string $key = null): string
    {
        return vsprintf('%s%s_%s', [
            self::PREFIX,
            $this->getVersion(),
            $key,
        ]);
    }

    // * Default to 1. As per agreement, new table versions will use new models
    private function getVersion()
    {
        return 1;
    }
}
