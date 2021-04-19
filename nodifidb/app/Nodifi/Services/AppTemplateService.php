<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\Tests\CommonHelpers;
use App\Nodifi\Service;

class AppTemplateService extends Service
{
    CONST TEMPLATE_PATH_WINDOWS = 'App\Http\Templates';
    CONST TEMPLATE_PATH_LINUX 	= 'app/Http/Templates';

    protected $paramName = 'template';

    protected function runService()
    {
        $application = $this->data;
        $template = $this->paramValue();

        $this->makeTemplate($application, $template);
    }

    private function makeTemplate($application, $template)
    {
        $template = str_replace('-', '', ucwords($template, '-'));
        $path = CommonHelpers::isWindows() ? SELF::TEMPLATE_PATH_WINDOWS : SELF::TEMPLATE_PATH_LINUX;
        $delimiter = CommonHelpers::isWindows() ? '\\' : '/';

        // absolute path is important so we can run this from processes initated from the browser
        $filename = base_path(). $delimiter . $path . $delimiter . "$template.php";

        $build = require $filename;

        $build($application);
    }
}