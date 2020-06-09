<?php

namespace App\Models\Flex;

class Setting extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}settings";

    public function block() {
        return $this->belongsTo("$this->modelPath/Block");
    }
}
