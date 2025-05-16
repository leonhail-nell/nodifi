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
    }
}
