<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Scramble\Attributes\HiddenFromPublicDocs;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\RouteInfo;
use ReflectionClass;
use ReflectionMethod;

/**
 * Marks operations as hidden from public documentation.
 *
 * Adds custom OpenAPI extensions to operations that should not appear in
 * public documentation. These extensions are then used by the document
 * transformer to filter operations based on access key permissions.
 */
class HiddenFromPublicDocsOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        // Get controller and method info from route
        $method = $routeInfo->reflectionMethod();

        if (! $method) {
            return;
        }

        $controller = $method->getDeclaringClass();

        // Check if controller class or method has HiddenFromPublicDocs attribute
        $isHidden = $this->hasHiddenAttribute($controller) || $this->hasHiddenAttribute($method);

        if (! $isHidden) {
            return;
        }

        // Mark as hidden from public docs (using extension property - will be prefixed with 'x-' in OpenAPI output)
        $operation->setExtensionProperty('hidden-from-public-docs', true);

        // Extract and add group name if available
        $groupName = $this->extractGroupName($controller);

        if ($groupName) {
            $operation->setExtensionProperty('hidden-group', $groupName);
        }
    }

    /**
     * Check if a reflection target has the HiddenFromPublicDocs attribute.
     */
    private function hasHiddenAttribute(ReflectionClass|ReflectionMethod $reflection): bool
    {
        return ! empty($reflection->getAttributes(HiddenFromPublicDocs::class));
    }

    /**
     * Extract the Scramble Group name from a controller class.
     */
    private function extractGroupName(ReflectionClass $controller): ?string
    {
        $groupAttributes = $controller->getAttributes(Group::class);

        if (empty($groupAttributes)) {
            return null;
        }

        $groupInstance = $groupAttributes[0]->newInstance();

        return $groupInstance->name ?? null;
    }
}
