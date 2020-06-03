<?php

namespace App\Models\Flex;

class Subscription extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{$this->prefix}_subscriptions";

    public function blocks() {
        return $this->belongsToMany("$this->modelPath\Block");
    }
}