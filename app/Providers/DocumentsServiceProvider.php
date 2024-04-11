<?php

declare(strict_types=1);

namespace App\Providers;

use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Documents;
use App\Documents\Generators\LaravelPdfGenerator;
use App\Documents\Generators\SnappyGenerator;
use Illuminate\Support\ServiceProvider;

class DocumentsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->when(Documents::class)
            ->needs(PdfGeneratorInterface::class)
            ->give([
                SnappyGenerator::class,
                LaravelPdfGenerator::class,
            ]);
    }
}
