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

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [ /* 'block_id', */ 'name','value','context' ];

    public function getRelated() {
        return [
            'block' => null,
        ];
    }

    public function block() {
        return $this->belongsTo("$this->modelPath\Block");
    }
}
