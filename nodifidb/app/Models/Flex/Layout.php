<?php

namespace App\Models\Flex;

class Layout extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{$this->prefix}_layouts";

    public function steps() {
        return $this->hasMany("$this->modelPath\Step");
    }

    public function spaces() {
        return $this->belongsToMany("$this->modelPath\Space");
    }
}
