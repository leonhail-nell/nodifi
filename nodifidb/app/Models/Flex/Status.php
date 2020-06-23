<?php

namespace App\Models\Flex;

class Status extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = "{prefix}statuses";

    public function application()
    {
        return $this->belongsTo("App\Models\Application\Application");
    }

    public function step()
    {
        return $this->belongsTo("$this->modelPath\Step");
    }

    public function flow()
    {
        // Laravel currently has no way for the child relationship to use a middle table
        // to get a record from parent table. i.e. hasManyThrough
        // This is an alternative approach
        return $this->step()->first()->flow();
    }
}
