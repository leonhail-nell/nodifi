<?php

declare(strict_types=1);

namespace App\Webhooks\Services;

/**
 * Service for extracting detailed schema information from Laravel Data classes and JsonResource classes.
 *
 * This service leverages Scramble's built-in TypeTransformer to extract comprehensive schema information
 * including property types, validation rules, nested objects, enums, and transformers
 * for generating OpenAPI 3.1 schema definitions.
 */
class WebhookSchemaExtractor
{
    /**
     * @var array<string, array> Cache of extracted schemas
     */
    private array $schemaCache = [];

    /**
     * @var array<string, string> Bidirectional mapping: schema name => class name
     */
    private array $schemaToClassMap = [];

    /**
     * @var array<string, string> Bidirectional mapping: class name => schema name
     */
    private array $classToSchemaMap = [];

    /**
     * Extract comprehensive schema information from a Laravel Data class or JsonResource
     *
     * @param  class-string  $dataClass
     * @return array OpenAPI 3.1 schema definition
     */
    public function extractSchema(string $dataClass): array
    {
        if (isset($this->schemaCache[$dataClass])) {
            return $this->schemaCache[$dataClass];
        }

        // Try to extract schema using custom extraction
        $schema = $this->extractSchemaFromClass($dataClass);

        $this->schemaCache[$dataClass] = $schema;

        return $schema;
    }

    /**
     * Extract all referenced schemas from a Laravel Data class
     *
     * @param  class-string  $dataClass
     * @return array<string, array> Array of schema definitions keyed by class name
     */
    public function extractAllReferencedSchemas(string $dataClass): array
    {
        $schemas = [];
        $processedClasses = [];

        // Extract schemas recursively
        $this->extractSchemasRecursively($dataClass, $schemas, $processedClasses);

        return $schemas;
    }

    /**
     * Get schema name for a class (maintains compatibility with existing formatter)
     */
    public function getSchemaName(string $className): string
    {
        // Check if we already have a mapping for this class
        if (isset($this->classToSchemaMap[$className])) {
            return $this->classToSchemaMap[$className];
        }

        $parts = explode('\\', $className);
        $shortName = end($parts);

        // Generate schema name using convention-based approach
        $schemaName = $this->generateSchemaName($className, $shortName, $parts);

        // Register the bidirectional mapping
        $this->registerSchemaMapping($className, $schemaName);

        return $schemaName;
    }

    /**
     * Generate a schema name from a class name using conventions
     */
    private function generateSchemaName(string $className, string $shortName, array $parts): string
    {
        // Handle naming collisions by including more namespace context
        // For webhook data classes, include the parent namespace to make them unique
        if (str_contains($className, '\\Webhooks\\Data\\')) {
            return 'Webhook'.$shortName;
        }

        // For other potential collisions, include the immediate parent namespace
        if (count($parts) >= 2) {
            $parentNamespace = $parts[count($parts) - 2];

            // Common collision patterns - check if this name might collide
            if (in_array($shortName, ['ReferralData', 'ApplicationData', 'UserData', 'ClientData'])) {
                return $parentNamespace.$shortName;
            }
        }

        return $shortName;
    }

    /**
     * Register a bidirectional mapping between schema name and class name
     */
    private function registerSchemaMapping(string $className, string $schemaName): void
    {
        $this->schemaToClassMap[$schemaName] = $className;
        $this->classToSchemaMap[$className] = $schemaName;
    }

    /**
     * Recursively extract schemas for a class and all its referenced classes
     */
    private function extractSchemasRecursively(string $className, array &$schemas, array &$processedClasses): void
    {
        // Avoid infinite recursion
        if (in_array($className, $processedClasses)) {
            return;
        }

        $processedClasses[] = $className;

        // Validate that the class exists before extracting schema
        if (! class_exists($className)) {
            return;
        }

        // Extract schema for current class
        /** @var class-string $className */
        $schema = $this->extractSchema($className);
        $schemaName = $this->getSchemaName($className);
        $schemas[$schemaName] = $schema;

        // Find referenced classes in the schema
        $referencedClasses = $this->findReferencedClasses($schema);

        // Recursively extract schemas for referenced classes
        foreach ($referencedClasses as $referencedClass) {
            $this->extractSchemasRecursively($referencedClass, $schemas, $processedClasses);
        }
    }

    /**
     * Find all classes referenced in a schema via $ref
     */
    private function findReferencedClasses(array $schema): array
    {
        $referencedClasses = [];

        // Check for direct $ref
        if (isset($schema['$ref'])) {
            $schemaName = basename($schema['$ref']);
            $className = $this->schemaNameToClassName($schemaName);

            if ($className) {
                $referencedClasses[] = $className;
            }
        }

        // Check properties for $ref
        if (isset($schema['properties'])) {
            foreach ($schema['properties'] as $property) {
                if (isset($property['$ref'])) {
                    $schemaName = basename($property['$ref']);
                    $className = $this->schemaNameToClassName($schemaName);

                    if ($className) {
                        $referencedClasses[] = $className;
                    }
                }
            }
        }

        return $referencedClasses;
    }

    /**
     * Convert schema name back to class name using registered mappings
     *
     * This method uses the bidirectional mapping built during schema extraction
     * to dynamically resolve schema names to their corresponding class names.
     */
    private function schemaNameToClassName(string $schemaName): ?string
    {
        // First, check our registered mappings (built during schema extraction)
        if (isset($this->schemaToClassMap[$schemaName])) {
            return $this->schemaToClassMap[$schemaName];
        }

        // Fallback: Try to discover the class using convention-based resolution
        return $this->discoverClassFromSchemaName($schemaName);
    }

    /**
     * Discover a class name from a schema name using convention-based strategies
     *
     * This is a fallback mechanism when the schema wasn't registered in our mapping.
     * It uses Composer's autoloader to dynamically discover classes without hardcoded namespaces.
     */
    private function discoverClassFromSchemaName(string $schemaName): ?string
    {
        // Strategy 1: Check if it's a fully qualified class name already
        if (class_exists($schemaName)) {
            $this->registerSchemaMapping($schemaName, $schemaName);

            return $schemaName;
        }

        // Strategy 2: Use Composer's class map to find the class
        $className = $this->findClassUsingComposerClassMap($schemaName);

        if ($className) {
            $this->registerSchemaMapping($className, $schemaName);

            return $className;
        }

        // Strategy 3: Handle prefixed schema names (e.g., "WebhookReferralData" -> "ReferralData")
        $unprefixedName = $this->stripCommonPrefixes($schemaName);

        if ($unprefixedName !== $schemaName) {
            return $this->discoverClassFromSchemaName($unprefixedName);
        }

        // Strategy 4: Handle parent namespace prefixes (e.g., "ResponsesReferralData" -> "ReferralData")
        if (preg_match('/^([A-Z][a-z]+)([A-Z].+)$/', $schemaName, $matches)) {
            $possibleShortName = $matches[2];
            $className = $this->findClassUsingComposerClassMap($possibleShortName);

            if ($className) {
                $this->registerSchemaMapping($className, $schemaName);

                return $className;
            }
        }

        return null;
    }

    /**
     * Find a class using Composer's class map
     *
     * This method leverages Composer's autoloader to find classes by their short name
     * without requiring hardcoded namespace patterns.
     */
    private function findClassUsingComposerClassMap(string $shortClassName): ?string
    {
        // Get all declared classes (includes autoloaded classes)
        $declaredClasses = get_declared_classes();

        // Search for a class ending with the short name
        foreach ($declaredClasses as $className) {
            if (str_ends_with($className, '\\'.$shortClassName) || $className === $shortClassName) {
                return $className;
            }
        }

        // Try to trigger autoloading by checking common patterns
        // This uses Composer's PSR-4 autoloading without hardcoding specific namespaces
        $composerClassLoader = $this->getComposerClassLoader();

        if ($composerClassLoader) {
            // Get PSR-4 prefixes and try to find the class
            $psr4Prefixes = $composerClassLoader->getPrefixesPsr4() ?: [];

            foreach ($psr4Prefixes as $prefix => $paths) {
                // Try the short class name directly under each prefix
                $possibleClass = rtrim($prefix, '\\').'\\'.$shortClassName;

                if (class_exists($possibleClass)) {
                    return $possibleClass;
                }

                // Try common subdirectories
                foreach (['Data', 'Responses', 'Resources', 'Http\\Responses'] as $subdir) {
                    $possibleClass = rtrim($prefix, '\\').'\\'.$subdir.'\\'.$shortClassName;

                    if (class_exists($possibleClass)) {
                        return $possibleClass;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Get Composer's class loader instance
     */
    private function getComposerClassLoader(): ?\Composer\Autoload\ClassLoader
    {
        // Get all autoload functions
        $autoloadFunctions = spl_autoload_functions();

        foreach ($autoloadFunctions as $autoloadFunction) {
            if (is_array($autoloadFunction) && $autoloadFunction[0] instanceof \Composer\Autoload\ClassLoader) {
                return $autoloadFunction[0];
            }
        }

        return null;
    }

    /**
     * Strip common prefixes from schema names
     *
     * Removes prefixes that are commonly added to avoid naming collisions
     * (e.g., "Webhook", "Response", etc.)
     */
    private function stripCommonPrefixes(string $schemaName): string
    {
        $prefixes = ['Webhook', 'Response', 'Data'];

        foreach ($prefixes as $prefix) {
            if (str_starts_with($schemaName, $prefix) && strlen($schemaName) > strlen($prefix)) {
                $withoutPrefix = substr($schemaName, strlen($prefix));

                // Only strip if the result starts with an uppercase letter (valid class name)
                if (ctype_upper($withoutPrefix[0])) {
                    return $withoutPrefix;
                }
            }
        }

        return $schemaName;
    }

    /**
     * Extract schema from a class using reflection and custom logic
     *
     * This method only handles Laravel Data classes with custom extraction.
     * For JsonResource classes and other types, we return an empty schema
     * to trigger the fallback to Scramble's native TypeTransformer, which
     * properly processes PHPDoc comments, @example annotations, and descriptions.
     */
    private function extractSchemaFromClass(string $className): array
    {
        if (! class_exists($className)) {
            return ['type' => 'object'];
        }

        $reflection = new \ReflectionClass($className);

        // Handle Laravel Data classes with custom extraction
        if ($this->isLaravelDataClass($reflection)) {
            return $this->extractLaravelDataSchema($reflection);
        }

        // Handle JsonResource classes with custom extraction that parses PHPDoc
        if ($this->isJsonResourceClass($reflection)) {
            return $this->extractJsonResourceSchema($reflection);
        }

        // For other classes, return basic object schema
        return ['type' => 'object'];
    }

    /**
     * Check if a class is a Laravel Data class
     */
    private function isLaravelDataClass(\ReflectionClass $reflection): bool
    {
        return $reflection->isSubclassOf('Spatie\LaravelData\Data') ||
               $reflection->isSubclassOf('App\Data\Data');
    }

    /**
     * Check if a class is a JsonResource class
     */
    private function isJsonResourceClass(\ReflectionClass $reflection): bool
    {
        return $reflection->isSubclassOf('Illuminate\Http\Resources\Json\JsonResource');
    }

    /**
     * Extract schema from JsonResource class by parsing the toArray() method
     */
    private function extractJsonResourceSchema(\ReflectionClass $reflection): array
    {
        if (! $reflection->hasMethod('toArray')) {
            return ['type' => 'object'];
        }

        $method = $reflection->getMethod('toArray');
        $fileName = $method->getFileName();
        $startLine = $method->getStartLine();
        $endLine = $method->getEndLine();

        if (! $fileName || ! $startLine || ! $endLine) {
            return ['type' => 'object'];
        }

        // Read the source code of the toArray method
        $source = file_get_contents($fileName);

        if ($source === false) {
            return ['type' => 'object'];
        }
        $lines = explode("\n", $source);
        $methodSource = implode("\n", array_slice($lines, $startLine - 1, $endLine - $startLine + 1));

        // Parse the return array to extract properties and their PHPDoc comments
        $properties = $this->parseJsonResourceToArrayMethod($methodSource);

        if (empty($properties)) {
            return ['type' => 'object'];
        }

        return [
            'type' => 'object',
            'properties' => $properties,
        ];
    }

    /**
     * Parse the toArray() method of a JsonResource to extract properties and PHPDoc
     */
    private function parseJsonResourceToArrayMethod(string $methodSource): array
    {
        $properties = [];

        // Find the return array
        if (! preg_match('/return\s*\[(.*?)\];/s', $methodSource, $matches)) {
            return $properties;
        }

        $arrayContent = $matches[1];

        // Split by property definitions (looking for 'key' => pattern)
        // This regex matches: optional PHPDoc comment block, followed by 'key' => value
        $pattern = '/(?:\/\*\*(.*?)\*\/\s*)?[\'"]([^\'"]+)[\'"]\s*=>/s';

        if (preg_match_all($pattern, $arrayContent, $propertyMatches, PREG_SET_ORDER)) {
            foreach ($propertyMatches as $match) {
                $phpDoc = $match[1];
                $propertyName = $match[2];

                $propertySchema = ['type' => 'string']; // Default type

                if ($phpDoc) {
                    // Extract description (lines that don't start with @)
                    $description = [];
                    $example = null;
                    $varType = null;

                    $docLines = explode("\n", $phpDoc);

                    foreach ($docLines as $line) {
                        $line = trim($line, " \t*");

                        if (str_starts_with($line, '@example')) {
                            $example = trim(substr($line, 8));
                        } elseif (str_starts_with($line, '@var')) {
                            $varType = trim(substr($line, 4));
                        } elseif (! str_starts_with($line, '@') && ! empty($line)) {
                            $description[] = $line;
                        }
                    }

                    // Set description if found
                    if (! empty($description)) {
                        $propertySchema['description'] = implode(' ', $description);
                    }

                    // Set example if found
                    if ($example !== null) {
                        $propertySchema['example'] = $example;
                    }

                    // Infer type from @var annotation
                    if ($varType) {
                        $propertySchema['type'] = $this->inferTypeFromVarAnnotation($varType);
                    }
                }

                $properties[$propertyName] = $propertySchema;
            }
        }

        return $properties;
    }

    /**
     * Infer OpenAPI type from @var annotation
     */
    private function inferTypeFromVarAnnotation(string $varType): string
    {
        $varType = strtolower(trim($varType));

        return match (true) {
            str_contains($varType, 'int') => 'integer',
            str_contains($varType, 'float') || str_contains($varType, 'double') => 'number',
            str_contains($varType, 'bool') => 'boolean',
            str_contains($varType, 'array') => 'array',
            default => 'string',
        };
    }

    /**
     * Extract schema from Laravel Data class using reflection
     */
    private function extractLaravelDataSchema(\ReflectionClass $reflection): array
    {
        $constructor = $reflection->getConstructor();

        if (! $constructor) {
            return ['type' => 'object'];
        }

        $properties = [];
        $required = [];

        // Get the name mapper for property name transformation
        $nameMapper = $this->getNameMapper($reflection);

        // Parse PHPDoc comments from the constructor source code
        $phpDocComments = $this->parseDataClassConstructorPhpDoc($reflection);

        foreach ($constructor->getParameters() as $parameter) {
            $propertyName = $parameter->getName();

            // Transform property name based on the mapper
            $transformedPropertyName = $this->transformPropertyName($propertyName, $nameMapper);

            // Get base type information from reflection
            $propertyType = $this->getParameterType($parameter);

            // Enhance with PHPDoc information if available
            if (isset($phpDocComments[$propertyName])) {
                $phpDoc = $phpDocComments[$propertyName];

                // Check if this is a constant value (overrides enum behavior)
                // @phpstan-ignore-next-line isset.offset, booleanAnd.alwaysFalse
                if (isset($phpDoc['const']) && $phpDoc['const'] === true && isset($phpDoc['example'])) {
                    // For constant values, use string type with the example as the only allowed value
                    $constantValue = $this->parseExampleValue($phpDoc['example'], 'string');
                    $propertyType = [
                        'type' => 'string',
                        'enum' => [$constantValue],
                        'example' => $constantValue,
                    ];

                    // Add description if available
                    if (! empty($phpDoc['description'])) {
                        $propertyType['description'] = $phpDoc['description'];
                    }
                } else {
                    // Normal property processing
                    // Add description
                    if (! empty($phpDoc['description'])) {
                        $propertyType['description'] = $phpDoc['description'];
                    }

                    // Add example
                    if (isset($phpDoc['example'])) {
                        $propertyType['example'] = $this->parseExampleValue($phpDoc['example'], $propertyType['type'] ?? 'string');
                    }

                    // Add enum values if specified
                    if (isset($phpDoc['values'])) {
                        $propertyType['enum'] = $phpDoc['values'];
                    }

                    // Override type if @var provides more specific information
                    if (isset($phpDoc['var'])) {
                        $varType = $this->inferTypeFromVarAnnotation($phpDoc['var']);

                        if ($varType !== 'string' || ! isset($propertyType['type'])) {
                            $propertyType['type'] = $varType;
                        }
                    }
                }
            }

            $properties[$transformedPropertyName] = $propertyType;

            // Add to required if not nullable and no default value
            if (! $parameter->allowsNull() && ! $parameter->isDefaultValueAvailable()) {
                $required[] = $transformedPropertyName;
            }
        }

        $schema = [
            'type' => 'object',
            'properties' => $properties,
        ];

        if (! empty($required)) {
            $schema['required'] = $required;
        }

        return $schema;
    }

    /**
     * Parse PHPDoc comments from Data class constructor parameters
     *
     * @return array<string, array{description?: string, example?: string, var?: string, values?: array}>
     */
    private function parseDataClassConstructorPhpDoc(\ReflectionClass $reflection): array
    {
        $constructor = $reflection->getConstructor();

        if (! $constructor) {
            return [];
        }

        $fileName = $constructor->getFileName();
        $startLine = $constructor->getStartLine();
        $endLine = $constructor->getEndLine();

        if (! $fileName || ! $startLine || ! $endLine) {
            return [];
        }

        // Read the source code of the constructor
        $source = file_get_contents($fileName);

        if ($source === false) {
            return [];
        }
        $lines = explode("\n", $source);
        $constructorSource = implode("\n", array_slice($lines, $startLine - 1, $endLine - $startLine + 1));

        return $this->extractPhpDocFromConstructorSource($constructorSource);
    }

    /**
     * Extract PHPDoc comments from constructor source code
     *
     * @return array<string, array{description?: string, example?: string, var?: string, values?: array}>
     */
    private function extractPhpDocFromConstructorSource(string $constructorSource): array
    {
        $phpDocComments = [];

        // Pattern to match: PHPDoc comment block followed by parameter declaration
        // Matches: /** ... */ [optional attributes] public type $paramName
        // The (?:#\[.*?\]\s*)* part matches zero or more attributes between PHPDoc and parameter
        $pattern = '/\/\*\*(.*?)\*\/\s*(?:#\[.*?\]\s*)*(?:public|protected|private)?\s*(?:readonly)?\s*(?:\?)?(?:[\w\\\\]+)?\s*\$(\w+)/s';

        if (preg_match_all($pattern, $constructorSource, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $phpDocBlock = $match[1];
                $parameterName = $match[2];

                $phpDocInfo = $this->parsePhpDocBlock($phpDocBlock);

                if (! empty($phpDocInfo)) {
                    $phpDocComments[$parameterName] = $phpDocInfo;
                }
            }
        }

        return $phpDocComments;
    }

    /**
     * Parse a PHPDoc block to extract description, annotations, etc.
     *
     * @return array{description?: string, example?: string, var?: string, values?: array, const?: bool}
     */
    private function parsePhpDocBlock(string $phpDocBlock): array
    {
        $info = [];
        $description = [];

        $docLines = explode("\n", $phpDocBlock);

        foreach ($docLines as $line) {
            $line = trim($line, " \t*");

            if (empty($line)) {
                continue;
            }

            if (str_starts_with($line, '@example')) {
                $info['example'] = trim(substr($line, 8));
            } elseif (str_starts_with($line, '@var')) {
                $info['var'] = trim(substr($line, 4));
            } elseif (str_starts_with($line, '@values')) {
                // Parse @values "value1,value2,value3" or @values value1,value2,value3
                $valuesString = trim(substr($line, 7));
                $valuesString = trim($valuesString, '"\'');
                $info['values'] = array_map('trim', explode(',', $valuesString));
            } elseif (str_starts_with($line, '@const')) {
                // Mark this property as a constant value (use example as the only allowed value)
                $info['const'] = true;
            } elseif (! str_starts_with($line, '@')) {
                $description[] = $line;
            }
        }

        if (! empty($description)) {
            $info['description'] = implode(' ', $description);
        }

        return $info;
    }

    /**
     * Parse example value and convert to appropriate type
     */
    private function parseExampleValue(string $example, string $type): mixed
    {
        // Remove quotes if present
        $example = trim($example, '"\'');

        return match ($type) {
            'integer' => (int) $example,
            'number' => (float) $example,
            'boolean' => filter_var($example, FILTER_VALIDATE_BOOLEAN),
            'array' => json_decode($example, true) ?? $example,
            default => $example,
        };
    }

    /**
     * Get the name mapper class for the given reflection class
     */
    private function getNameMapper(\ReflectionClass $reflection): ?string
    {
        $attributes = $reflection->getAttributes();

        foreach ($attributes as $attribute) {
            $attributeName = $attribute->getName();

            // Check for MapName, MapOutputName, or MapInputName attributes
            if (in_array($attributeName, [
                'Spatie\LaravelData\Attributes\MapName',
                'Spatie\LaravelData\Attributes\MapOutputName',
                'Spatie\LaravelData\Attributes\MapInputName',
            ])) {
                $args = $attribute->getArguments();

                if (! empty($args)) {
                    return $args[0];
                }
            }
        }

        return null;
    }

    /**
     * Transform property name based on the mapper class
     */
    private function transformPropertyName(string $propertyName, ?string $mapperClass): string
    {
        if (! $mapperClass) {
            return $propertyName;
        }

        return match ($mapperClass) {
            'Spatie\LaravelData\Mappers\SnakeCaseMapper' => $this->camelToSnakeCase($propertyName),
            'App\Data\Mappers\KebabCaseMapper' => $this->camelToKebabCase($propertyName),
            default => $propertyName,
        };
    }

    /**
     * Convert camelCase to snake_case
     */
    private function camelToSnakeCase(string $input): string
    {
        $result = preg_replace('/(?<!^)[A-Z]/', '_$0', $input);

        return strtolower($result ?? $input);
    }

    /**
     * Convert camelCase to kebab-case
     */
    private function camelToKebabCase(string $input): string
    {
        $result = preg_replace('/(?<!^)[A-Z]/', '-$0', $input);

        return strtolower($result ?? $input);
    }

    /**
     * Get OpenAPI type information for a parameter
     */
    private function getParameterType(\ReflectionParameter $parameter): array
    {
        $type = $parameter->getType();

        if (! $type) {
            return ['type' => 'string'];
        }

        if ($type instanceof \ReflectionNamedType) {
            return $this->mapPhpTypeToOpenApi($type->getName(), $type->allowsNull());
        }

        return ['type' => 'string'];
    }

    /**
     * Map PHP types to OpenAPI schema types
     */
    private function mapPhpTypeToOpenApi(string $phpType, bool $nullable = false): array
    {
        $schema = match ($phpType) {
            'string' => ['type' => 'string'],
            'int', 'integer' => ['type' => 'integer'],
            'float', 'double' => ['type' => 'number'],
            'bool', 'boolean' => ['type' => 'boolean'],
            'array' => ['type' => 'array'],
            'Carbon\CarbonInterface', 'DateTimeInterface', 'DateTime', 'Carbon\Carbon' => [
                'type' => 'string',
                'format' => 'date-time',
            ],
            'Illuminate\Support\Collection', 'Illuminate\Database\Eloquent\Collection' => [
                'type' => 'array',
                'items' => ['type' => 'object'],
            ],
            default => $this->handleCustomType($phpType),
        };

        if ($nullable) {
            $schema['nullable'] = true;
        }

        return $schema;
    }

    /**
     * Handle custom types (enums, classes, etc.)
     */
    private function handleCustomType(string $phpType): array
    {
        // Check if it's an enum
        if (class_exists($phpType) && enum_exists($phpType)) {
            $reflection = new \ReflectionEnum($phpType);
            $cases = array_map(fn ($case) => $case->value ?? $case->name, $reflection->getCases());

            return [
                'type' => 'string',
                'enum' => $cases,
            ];
        }

        // Check if it's a class that we should reference
        if (class_exists($phpType)) {
            $shortName = (new \ReflectionClass($phpType))->getShortName();

            return ['$ref' => "#/components/schemas/{$shortName}"];
        }

        return ['type' => 'string'];
    }
}
