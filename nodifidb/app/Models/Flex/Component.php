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

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    public function getRelated() {
        return [
            'blocks' => null,
        ];
    }

    public function blocks() {
        return $this->hasMany("$this->modelPath\Block");
    }
}
