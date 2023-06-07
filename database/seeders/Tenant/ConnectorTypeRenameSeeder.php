<?php

namespace Database\Seeders\Tenant;

use App\Models\Application\ConnectorType;
use Illuminate\Database\Seeder;

class ConnectorTypeRenameSeeder extends Seeder
{
    public function run(): void
    {
        ConnectorType::where('slug', 'connector-submission-personal-now-finance')->update([
            'name' => 'Now Finance Submission',
            'description' => 'Submit a Now Finance finance application.',
            'slug' => 'connector-submission-now-finance',
        ]);
        ConnectorType::where('slug', 'connector-submission-asset-plenti')->update([
            'name' => 'Plenti Submission - Secured',
            'description' => 'Submit a Plenti secured finance application.',
            'slug' => 'connector-submission-plenti-secured',
        ]);
        ConnectorType::where('slug', 'connector-submission-personal-plenti')->update([
            'name' => 'Plenti Submission - Unsecured',
            'description' => 'Submit a Plenti unsecured finance application.',
            'slug' => 'connector-submission-plenti-unsecured',
        ]);
        ConnectorType::where('slug', 'connector-submission-personal-society-one')->update([
            'name' => 'Society One Submission',
            'description' => 'Submit a Society One finance application.',
            'slug' => 'connector-submission-society-one',
        ]);
        ConnectorType::where('slug', 'connector-submission-asset-pepper')->update([
            'name' => 'Pepper Submission',
            'description' => 'Submit a Pepper finance application.',
            'slug' => 'connector-submission-pepper',
        ]);
        ConnectorType::where('slug', 'connector-submission-asset-morris')->update([
            'name' => 'Morris Submission',
            'description' => 'Submit a Morris finance application.',
            'slug' => 'connector-submission-morris',
        ]);
        ConnectorType::where('slug', 'connector-submission-asset-wisr-auto')->update([
            'name' => 'Wisr Submission',
            'description' => 'Submit a Wisr finance application.',
            'slug' => 'connector-submission-wisr',
        ]);
        ConnectorType::where('slug', 'connector-submission-secured-money-place')->update([
            'description' => 'Submit a Money Place finance application.',
            'slug' => 'connector-submission-money-place',
        ]);
    }
}
