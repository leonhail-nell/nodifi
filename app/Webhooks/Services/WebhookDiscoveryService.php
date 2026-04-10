<?php

declare(strict_types=1);

namespace App\Webhooks\Services;

use App\Attributes\Webhook;
use App\Enums\Platform;
use Composer\Autoload\ClassLoader;
use Error;
use Exception;
use Illuminate\Support\Str;
use ReflectionClass;

class WebhookDiscoveryService
{
    public function discoverWebhooks(): array
    {
        return collect($this->discoverClasses())
            ->flatMap(fn (array $attributes, string $name) => collect($attributes)
                ->map(fn ($attribute) => $attribute->newInstance())
                ->filter(fn (Webhook $webhook) => $webhook->platform === $this->platform())
                ->map(fn (Webhook $webhook) => [
                    'webhook' => $webhook,
                    'dataClass' => $name,
                ]))
            ->values()
            ->all();
    }

    public function platform(): Platform
    {
        return once(fn () => match (true) {
            Str::of(request()->url())->contains('exchange') => Platform::Afx,
            isIntroducerPortal() => Platform::IntroducerPortal,
            default => Platform::Nodifi,
        });
    }

    /**
     * Discover classes with the Webhook attribute
     *
     * Uses Composer's class map for efficient discovery instead of filesystem scanning.
     * This is more performant and doesn't require hardcoded paths.
     */
    private function discoverClasses(): array
    {
        $classes = [];

        // Get Composer's class map which contains all autoloadable classes
        $classMap = $this->getComposerClassMap();

        foreach ($classMap as $className => $filePath) {
            // Only check classes in the App namespace (and Tests for testing)
            if (! str_starts_with($className, 'App\\') && ! str_starts_with($className, 'Tests\\')) {
                continue;
            }

            // Skip if the file doesn't exist (Composer class map can have stale entries)
            if ($filePath && ! file_exists($filePath)) {
                continue;
            }

            try {
                // Skip if class doesn't exist or can't be autoloaded
                if (! class_exists($className)) {
                    continue;
                }

                $reflection = new ReflectionClass($className);

                // Check for Webhook attribute
                if ($attributes = $reflection->getAttributes(Webhook::class)) {
                    $classes[$className] = $attributes;
                }
            } catch (Error|Exception $e) {
                // Skip classes that can't be reflected or loaded
                continue;
            }
        }

        return $classes;
    }

    /**
     * Get Composer's class map
     *
     * Returns an array of class name => file path mappings from Composer's autoloader.
     */
    private function getComposerClassMap(): array
    {
        $composerClassLoader = $this->getComposerClassLoader();

        if (! $composerClassLoader) {
            // Fallback to empty array if class loader not found
            return [];
        }

        // Get the class map from Composer
        $classMap = $composerClassLoader->getClassMap();

        // Also get classes from PSR-4 by scanning declared classes
        // This catches classes that were autoloaded but not in the static class map
        foreach (get_declared_classes() as $className) {
            if (! isset($classMap[$className])) {
                $classMap[$className] = ''; // Path not needed for already-loaded classes
            }
        }

        return $classMap;
    }

    /**
     * Get Composer's class loader instance
     */
    private function getComposerClassLoader(): ?ClassLoader
    {
        $autoloadFunctions = spl_autoload_functions();

        foreach ($autoloadFunctions as $autoloadFunction) {
            if (is_array($autoloadFunction) && $autoloadFunction[0] instanceof ClassLoader) {
                return $autoloadFunction[0];
            }
        }

        return null;
    }
}
