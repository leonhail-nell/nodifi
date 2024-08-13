<?php

namespace App\Nodifi\Services;

use App\Events\Application\Template;
use App\Nodifi\Service;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class AppTemplateService extends Service
{
    protected $name = 'template';

    /**
     * @throws \InvalidArgumentException
     */
    public static function makeTemplate($application, $template)
    {
        $template = str_replace('-', '', ucwords($template, '-'));

        // absolute path is important so we can run this from processes initated from the browser
        if (! file_exists($filename = base_path("app/Http/Templates/{$template}.php"))) {
            Log::info('Application template `{template}` does not exist.', [
                'template' => $template,
            ]);

            throw new InvalidArgumentException("Application template `{$template}` does not exist.");
        }

        $build = require $filename;

        $build($application);
    }

    protected function runService()
    {
        $application = $this->data();
        $template = $this->paramValue();

        self::makeTemplate($application, $template);

        event(new Template($application, $template));
    }
}
