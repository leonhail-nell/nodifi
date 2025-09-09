<?php

use App\Models\Application\Application;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        Application::whereNotNull('meta_data')->each(function (Application $application) {
            $application->update([
                'meta_data' => json_decode(json_decode($application->getRawOriginal('meta_data'))),
            ]);
        });
    }
};
