<?php

namespace App\Models\Flex;

class Space extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{$this->prefix}_spaces";

    public function blocks() {
        return $this->hasMany("$this->modelPath\Block");
    }

    public function layouts() {
        return $this->belongsToMany("$this->modelPath\Layout");
    }
}
