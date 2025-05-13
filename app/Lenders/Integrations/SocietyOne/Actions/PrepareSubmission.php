<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Actions;

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplicationQuote;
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
                    fn ($app) => tap($app, SubmitApplicationQuote::fromModel(...)),
                    fn ($app) => tap($app, fn ($a) => SubmitApplication::fromModel($a, 'quote-id')),
                ])
                ->then(fn () => null);
        } catch (Throwable $e) {
            Log::error('Society One unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
