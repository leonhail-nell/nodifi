<?php

namespace App\Models\Flex;

class Component extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}components";

    public function blocks() {
        return $this->hasMany("$this->modelPath\Block");
    }
}
