<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;

class InsightsKnowledgeBaseChange extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'hash_id';

    protected $keyType = 'string';

    protected $guarded = [];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            $model->hash_id = blank($model->hash_id) ? $model->hashId() : $model->hash_id;
        });
    }

    protected function hashId(): string
    {
        $concatenated = $this->lender.
                       $this->source.
                       $this->applicant_type.
                       $this->loan_type.
                       $this->classification.
                       $this->industry.
                       $this->name.
                       $this->type.
                       $this->label.
                       $this->summary;

        return hash('sha256', $concatenated);
    }
}
