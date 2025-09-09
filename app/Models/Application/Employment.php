<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Data\Employer;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * As we have historically considered employment a form of income, it can sometimes
 * get a little murky when working with employment-specific instances for lender
 * submission. This model extends Income and scopes model results accordingly.
 *
 * @property-read \App\Data\Employer $employer
 * @property-read \App\Models\Application\Person $person
 */
class Employment extends Income
{
    use HasFactory;

    protected $table = 'incomes';

    protected static function booted()
    {
        static::addGlobalScope('employment', function (Builder $builder) {
            $builder
                ->whereIn('kind_id', [
                    Kinds\Income::PAYGEmployment()->value,
                    Kinds\Income::selfEmployed()->value,
                ]);
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphToMany<\App\Models\Application\Person, $this>
     */
    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'incomeable', foreignPivotKey: 'income_id');
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('income_situation', Values\IncomeSituation::current()->value);
    }

    /**
     * We consider a person's oldest current employment record their primary employment.
     */
    public function scopePrimary(Builder $query): void
    {
        $query
            ->current()
            ->oldest('start_date')
            ->take(1);
    }

    protected function employer(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->kind_id) {
                Kinds\Income::PAYGEmployment()->value => Employer::fromPaygEmployment($this),
                Kinds\Income::selfEmployed()->value => Employer::fromSelfEmployment($this),
            }
        );
    }

    /**
     * Employment, whether PAYG or self-employed, should only ever be related to a single person.
     */
    protected function person(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->people->first() ?: new Person()
        );
    }
}
