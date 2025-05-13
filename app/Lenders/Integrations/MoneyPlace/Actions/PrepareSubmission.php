<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions;

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\SubmitQuote;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\UpdateEstimateOffer;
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
                    fn ($app) => tap($app, SubmitQuote::fromApplication(...)),
                    fn ($app) => tap($app, EstimateOffer::fromApplication(...)),
                    fn ($app) => tap($app, UpdateEstimateOffer::fromApplication(...)),
                    fn ($app) => tap($app, SubmitApplication::fromApplication(...)),
                ])
                ->then(fn () => null);
        } catch (Throwable $e) {
            Log::error('Money Place unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
