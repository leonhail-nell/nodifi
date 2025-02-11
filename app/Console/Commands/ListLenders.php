<?php

namespace App\Console\Commands;

use App\Enums\LenderFeature;
use App\Models\Application\Lender;
use App\Tenant;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ListLenders extends Command
{
    protected $signature = 'lenders:list {--slug=  : Return only a specific lender by slug.}
                                         {--type=* : Return only lenders supporting a given loan type.}';

    protected $description = 'List all lenders and their supported loan types.';

    public function handle(): void
    {
        tenancy()->initialize(Tenant::first());

        Validator::validate([
            'slug' => $this->option('slug'),
            'type' => $this->option('type'),
        ], [
            'slug' => [
                'sometimes',
                'nullable',
                Rule::exists(Lender::class),
            ],
            'type' => [
                'sometimes',
                'array',
            ],
            'type.*' => Rule::in(
                $features = array_map(fn (LenderFeature $feature) => $feature->name, LenderFeature::cases()),
            ),
        ]);

        $this->table(['Name', 'Slug', ...$features], $this->lenders());
    }

    protected function lenders(): array
    {
        return Lender::query()
            ->when($this->option('slug'), fn (Builder $query) => $query->where('slug', $this->option('slug')))
            ->when($this->option('type'), fn (Builder $query) => $query->supportsAny(
                array_map(fn ($type) => constant("App\Enums\LenderFeature::{$type}"), $this->option('type')),
            ))
            ->orderBy('name')
            ->get()
            ->map(fn (Lender $lender) => [
                $lender->name,
                $lender->slug,
                ...array_map(fn (LenderFeature $feature) => $lender->supports($feature) ? '✅' : '❌', LenderFeature::cases()),
            ])
            ->toArray();
    }
}
