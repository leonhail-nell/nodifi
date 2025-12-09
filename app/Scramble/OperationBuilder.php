<?php

declare(strict_types=1);

namespace App\Scramble;

use Dedoc\Scramble\Contracts\OperationTransformer;
use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\OpenApiContext;
use Dedoc\Scramble\Support\ContainerUtils;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\TypeTransformer;
use Dedoc\Scramble\Support\OperationBuilder as BaseOperationBuilder;
use Dedoc\Scramble\Support\RouteInfo;
use InvalidArgumentException;

class OperationBuilder extends BaseOperationBuilder
{
    public function build(
        RouteInfo $routeInfo,
        OpenApi $openApi,
        GeneratorConfig $config,
        TypeTransformer $typeTransformer,
    ) {
        $operation = new Operation('get');

        foreach ($config->operationTransformers->all() as $operationTransformerClass) {
            $instance = is_callable($operationTransformerClass)
                ? $operationTransformerClass
                : ContainerUtils::makeContextable($operationTransformerClass, [
                    OpenApi::class => $openApi,
                    OpenApiContext::class => $typeTransformer->context,
                    GeneratorConfig::class => $config,
                    TypeTransformer::class => $typeTransformer,
                ]);

            if (is_callable($instance)) {
                $instance($operation, $routeInfo);

                continue;
            }

            if ($instance instanceof OperationTransformer) {
                $instance->handle($operation, $routeInfo);

                continue;
            }

            throw new InvalidArgumentException('(callable(Operation, RouteInfo): void)|OperationTransformer type for operation transformer expected, received '.$instance::class);
        }

        return $operation;
    }
}
