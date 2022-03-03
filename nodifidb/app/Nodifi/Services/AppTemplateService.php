<?php

namespace App\Nodifi\Services;

use App\Events\Application\Template;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Service;
use InvalidArgumentException;

class AppTemplateService extends Service
{
    const TEMPLATE_PATH_WINDOWS = '\App\Http\Templates\\';
    const TEMPLATE_PATH_LINUX = '/app/Http/Templates/';

    protected $name = 'template';

    protected function runService()
    {
        $application = $this->data();
        $template = $this->paramValue();

        self::makeTemplate($application, $template);

        event(new Template($application, $template));
    }

    /**
     * @throws \InvalidArgumentException
     */
    public static function makeTemplate($application, $template)
    {
        $template = str_replace('-', '', ucwords($template, '-'));
        $path = CommonHelpers::isWindows() ? SELF::TEMPLATE_PATH_WINDOWS : SELF::TEMPLATE_PATH_LINUX;

        // absolute path is important so we can run this from processes initated from the browser
        if (! file_exists($filename = base_path("{$path}{$template}.php"))) {
            throw new InvalidArgumentException("Application template {$template} does not exist.");
        }

        $build = require $filename;

        $build($application);
    }
}
