<?php

declare(strict_types=1);

namespace App\Scramble;

use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\RouteInfo;

/**
 * Ensures External API error responses have the correct {message: string} schema.
 *
 * This extension runs after ResponseExtension and fixes any error responses that
 * have an incorrect 'string' type (which happens when #[Response] attributes are
 * used without a type parameter).
 *
 * External API routes are identified by route names starting with 'external-api:'.
 */
class ExternalApiErrorResponseExtension extends OperationExtension
{
    private const ERROR_CODES_TO_FIX = [401, 403, 404];

    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        // Only apply to External API routes
        if (! $this->isExternalApiRoute($routeInfo)) {
            return;
        }

        foreach ($operation->responses ?? [] as $response) {
            if (! $response instanceof Response) {
                continue;
            }

            if (! in_array($response->code, self::ERROR_CODES_TO_FIX, true)) {
                continue;
            }

            // Check if the response has a plain string schema (incorrect)
            $content = $response->content['application/json'] ?? null;

            if (! $content instanceof Schema || ! $this->isPlainStringSchema($content)) {
                continue;
            }

            // Replace with correct {message: string} schema
            $response->setContent('application/json', Schema::fromType(
                (new ObjectType())
                    ->addProperty('message', (new StringType())->setDescription('Error overview.'))
                    ->setRequired(['message'])
            ));
        }
    }

    private function isExternalApiRoute(RouteInfo $routeInfo): bool
    {
        return str_starts_with($routeInfo->route->getName() ?: '', 'external-api:');
    }

    private function isPlainStringSchema(Schema $schema): bool
    {
        return $schema->type instanceof StringType
            && empty($schema->type->properties ?? []);
    }
}
