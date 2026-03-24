<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Events\Application\Template;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

final readonly class ApplyTemplate
{
    /**
     * Apply a named template to the given application.
     *
     * Normalises the template name (e.g. 'consumer-individual' → 'ConsumerIndividual'),
     * loads the corresponding template file from `app/Http/Templates/`, executes it against
     * the application, and dispatches the `Template` event for audit logging.
     *
     * @throws InvalidArgumentException when the template file does not exist.
     */
    public function __invoke(Application $application, string $template, ?User $user = null): Application
    {
        $template = str_replace('-', '', ucwords($template, '-'));

        // Absolute path is important so this can run from processes initiated from the browser.
        if (! file_exists($filename = base_path("app/Http/Templates/{$template}.php"))) {
            Log::info('Application template `{template}` does not exist.', [
                'template' => $template,
            ]);

            throw new InvalidArgumentException("Application template `{$template}` does not exist.");
        }

        $build = require $filename;

        $build($application);

        Template::dispatch($application, $template, $user);

        Log::info('Applied application template.', [
            'application_id' => $application->id,
            'template' => $template,
        ]);

        return $application;
    }
}
