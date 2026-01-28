<?php

declare(strict_types=1);

namespace App\Scramble\Actions;

use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Container\Attributes\Config;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use ReflectionClass;
use Symfony\Component\Finder\Finder;

/**
 * Discovers Scramble documentation groups from controllers with hidden endpoints.
 *
 * Scans configured controller directories to find classes or methods marked with the
 * HiddenFromPublicDocs attribute, then extracts their associated Scramble
 * Group attributes to build a list of available documentation groups.
 *
 * Results are cached per request using the once() helper.
 */
final readonly class DiscoverHiddenDocumentationGroups
{
    /**
     * @param  array<int, string>  $searchPaths  Directories to scan for controllers
     */
    public function __construct(
        private Finder $finder,
        #[Config('scramble.hidden_docs.paths')] private array $searchPaths = [],
    ) {}

    /**
     * Discover all Scramble groups that contain hidden documentation endpoints.
     *
     * @return Collection<int, string> Unique sorted collection of group names
     */
    public function __invoke(): Collection
    {
        /** @var \Illuminate\Support\Collection<int, string> */
        return once(fn () => collect($this->getControllerPaths())
            ->map($this->extractGroupsFromController(...))
            ->flatten()
            ->unique()
            ->sort()
            ->values());
    }

    /**
     * Get all controller file paths to scan.
     *
     * @return array<string>
     */
    private function getControllerPaths(): array
    {
        return collect($this->finder->files()->in(array_map(
            fn (string $path) => base_path($path),
            $this->searchPaths
        ))->name('*Controller.php'))->all();
    }

    /**
     * Extract group names from a controller file if it has hidden endpoints.
     *
     * @return Collection<int, string>
     */
    private function extractGroupsFromController(string $filePath): Collection
    {
        $groups = collect();

        rescue(function () use ($groups, $filePath) {
            /** @var class-string $className */
            $className = $this->getClassNameFromPath($filePath);

            if (! $className) {
                return $groups;
            }

            $reflection = new ReflectionClass($className);

            // Check if class has HiddenFromPublicDocs attribute
            $classIsHidden = ! empty($reflection->getAttributes(HiddenFromPublicDocs::class));

            // Check if any methods have HiddenFromPublicDocs attribute
            $hasHiddenMethods = collect($reflection->getMethods())
                ->filter->getAttributes(HiddenFromPublicDocs::class)
                ->isNotEmpty();

            // Only extract groups if controller or its methods are hidden
            if (! $classIsHidden && ! $hasHiddenMethods) {
                return $groups;
            }

            // Extract group from class-level Group attribute
            collect($reflection->getAttributes(Group::class))->each(
                fn ($attribute) => $groups->push($attribute->newInstance()->name)
            );
        }, report: false);

        return $groups;
    }

    /**
     * Infer fully qualified class name from file path using PSR-4 conventions.
     *
     * Converts a file path to a class name by leveraging Composer's PSR-4 autoloading.
     * Since we follow standard PSR-4 conventions (app/ -> App\, tests/ -> Tests\),
     * we can safely transform paths to class names.
     */
    private function getClassNameFromPath(string $filePath): ?string
    {
        // Apply PSR-4 conventions: app/ -> App\, tests/ -> Tests\
        $className = Str::of($filePath)
            ->replaceFirst(base_path().DIRECTORY_SEPARATOR, '')
            ->replace(DIRECTORY_SEPARATOR, '\\')
            ->replaceLast('.php', '')
            ->ucfirst()
            ->toString();

        return class_exists($className) ? $className : null;
    }
}
