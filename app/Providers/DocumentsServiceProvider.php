<?php

declare(strict_types=1);

namespace App\Providers;

use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Documents;
use App\Documents\Generators\GotenbergGenerator;
use App\Documents\Generators\LaravelPdfGenerator;
use App\Documents\Generators\SnappyGenerator;
use Gotenberg\Gotenberg;
use Gotenberg\Modules\ChromiumPdf;
use Illuminate\Support\ServiceProvider;

class DocumentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ChromiumPdf::class, function () {
            $chromiumPdf = Gotenberg::chromium(config('gotenberg.url'))->pdf();

            if (extension_loaded('ddtrace')) {
                $chromiumPdf->trace(\DDTrace\logs_correlation_trace_id(), 'X-DataDog-Trace-Id'); // @phpstan-ignore-line
            }

            return $chromiumPdf;
        });
    }

    public function boot(): void
    {
        $this->app->when(Documents::class)
            ->needs(PdfGeneratorInterface::class)
            ->give([
                SnappyGenerator::class,
                LaravelPdfGenerator::class,
                GotenbergGenerator::class,
            ]);
    }
}
