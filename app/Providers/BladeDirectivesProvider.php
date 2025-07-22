<?php

declare(strict_types=1);

namespace App\Providers;

use App\Vite as TenantVite;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeDirectivesProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Accesses vite resources while maintaining compatability with
        // tenancy.
        Blade::directive('tenantVite', function ($expression) {
            $class = TenantVite::class;

            return "<?php echo app('{$class}')->__invoke({$expression}); ?>";
        });

        Blade::directive('baseVite', function ($expression) {
            $class = Vite::class;

            return "<?php echo app('{$class}')->__invoke({$expression}); ?>";
        });

        /**
         * ======================================================================
         * The following directives have been backported from spatie/laravel-pdf
         * so that we can uninstall the package.
         * ======================================================================
         */
        Blade::directive('pageBreak', function () {
            return "<?php echo '<div style=\"page-break-after: always;\"></div>'; ?>";
        });

        Blade::directive('pageNumber', function () {
            return "<?php echo '<span class=\"pageNumber\"></span>'; ?>";
        });

        Blade::directive('totalPages', function () {
            return "<?php echo '<span class=\"totalPages\"></span>'; ?>";
        });

        /**
         * This directive has been modified from the original so it only outputs the data URI
         * instead of an <img> tag.
         */
        Blade::directive('inlinedImage', function ($url) {
            return "<?php
                \$url = \Illuminate\Support\Str::of({$url})->trim(\"'\")->trim('\"')->value();

                if (! \Illuminate\Support\Str::of(\$url)->isUrl()) {
                    try {
                        \$content = @file_get_contents(\$url);
                    } catch(\Exception \$exception) {
                        return;
                    }
                } else {
                    \$response = \Illuminate\Support\Facades\Http::get(\$url);

                    if (! \$response->successful()) {
                        return;
                    }

                    \$content = \$response->body();
                }

                \$mime = (new finfo(FILEINFO_MIME_TYPE))->buffer(\$content) ?: 'image/png';

                echo 'data:'.\$mime.';base64,'.base64_encode(\$content);
            ?>";
        });

        /**
         * ======================================================================
         */
    }
}
