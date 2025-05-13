<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Models\Application\Application;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            App::make(Pipeline::class)
                ->send($application)
                ->through([
                    fn ($app) => tap($app, RateEstimate::fromModel(...)),
                    fn ($app) => tap($app, fn ($a) => SubmitApplication::forRateEstimateOffer('rate-offer-id', $a)),
                ])
                ->then(fn () => null);
        } catch (Throwable $e) {
            Log::error('Wisr unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
