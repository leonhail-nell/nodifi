<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Vite;
use Illuminate\Support\Facades\Facade;

trait ManagesViteAssets
{
    public function withoutTenantedVite()
    {
        $this->withoutVite();

        Facade::clearResolvedInstance(Vite::class);

        $this->app->instance(Vite::class, new class()
        {
            public function __invoke()
            {
                return '';
            }

            public function __call($name, $arguments)
            {
                return '';
            }

            public function __toString()
            {
                return '';
            }

            public function useIntegrityKey()
            {
                return $this;
            }

            public function useBuildDirectory()
            {
                return $this;
            }

            public function useHotFile()
            {
                return $this;
            }

            public function withEntryPoints()
            {
                return $this;
            }

            public function useScriptTagAttributes()
            {
                return $this;
            }

            public function useStyleTagAttributes()
            {
                return $this;
            }

            public function preloadedAssets()
            {
                return [];
            }
        });
    }
}
