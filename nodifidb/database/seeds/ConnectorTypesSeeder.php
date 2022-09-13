<?php

use App\Models\Application\ConnectorType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class ConnectorTypesSeeder extends Seeder
{
    public function run()
    {
        $this->data()->each(function (array $record) {
            ConnectorType::updateOrCreate(Arr::only($record, [
                'id',
                'slug',
            ]), Arr::only($record, [
                'description',
                'lender_quote_algorithm_slug',
                'name',
            ]));
        });
    }

    private function data(): Collection
    {
        return collect([
            [
                'id' => 1,
                'slug' => 'connector-now-finance',
                'lender_quote_algorithm_slug' => 'api-personal-now-finance',
                'name' => 'Now Finance',
                'description' => 'Submit a Now Finance application',
            ],
            [
                'id' => 2,
                'slug' => 'connector-plenti-asset',
                'lender_quote_algorithm_slug' => 'api-asset-plenti',
                'name' => 'Plenti - Asset',
                'description' => 'Submit a Plenti asset finance application',
            ],

            [
                'id' => 3,
                'slug' => 'connector-plenti-personal',
                'lender_quote_algorithm_slug' => 'api-personal-plenti',
                'name' => 'Plenti - Personal',
                'description' => 'Submit a Plenti personal finance application',
            ],
            [
                'id' => 4,
                'slug' => 'connector-society-one',
                'lender_quote_algorithm_slug' => 'api-personal-society-one',
                'name' => 'Society One',
                'description' => 'Submit a Society One application',
            ],
        ]);
    }
}
