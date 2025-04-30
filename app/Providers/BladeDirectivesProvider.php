<?php

declare(strict_types=1);

namespace App\Providers;

use App\Vite;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeDirectivesProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Accesses vite resources while maintaining compatability with
        // tenancy.
        Blade::directive('tenantVite', function ($expression) {
            $class = Vite::class;

            return "<?php echo app('{$class}')->__invoke({$expression}); ?>";
        });
    }
}
