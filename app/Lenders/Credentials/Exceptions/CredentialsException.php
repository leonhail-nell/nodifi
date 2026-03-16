<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\Exceptions;

use App\AccountSettings\Integrations\CredentialsAdapters\DefaultCredentialsAdapter;
use App\Models\Application\ConnectorType;
use App\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class CredentialsException extends Exception
{
    public static function noActiveCredentials(): self
    {
        return new self('No active credentials for the selected lender.');
    }

    public static function noSupportedConnectors(): self
    {
        return new self('The application cannot be submitted with any available connectors.');
    }

    public static function noApplicationOwner(): self
    {
        return new self('The application has no owner.');
    }

    public static function noDefaults(string $slug): self
    {
        return new self("There are no default credentials for `{$slug}`.");
    }

    public static function noDirectAccess(): self
    {
        return new self('Do not access lender credentials directly.');
    }

    public static function noDynamicProperties(): self
    {
        return new self('Setting of dynamic credential properties is disallowed.');
    }

    public static function noLenderQuoteAlgorithm(): self
    {
        return new self('The application is not associated with a lender quote algorithm.');
    }

    public static function noLenderSelected(): self
    {
        return new self('The application has not selected a lender.');
    }

    public static function undefinedProperty(string $property, string $class): self
    {
        return new self("The property `{$property}` does not exist on `{$class}`.");
    }

    public static function unassociatedType(): self
    {
        return new self('The connector does not have an associated type');
    }

    public static function unhandledConnectorType(ConnectorType $type): self
    {
        return new self("There is no credential for connector type `{$type->slug}`.");
    }

    public static function unhandledLenderQuoteAlgorithm(string $slug): self
    {
        return new self("There is no credential for lender quote algorithm `{$slug}`.");
    }

    public static function noAdapter(string $class): self
    {
        return new self(sprintf(
            'The provided credentials class `%s` has not been adapted for use with this feature. You will need to create an adapter, or use `%s`.',
            $class,
            DefaultCredentialsAdapter::class
        ));
    }

    public static function multipleCredentialsFound(User $user, ConnectorType $connectorType): self
    {
        return new self(sprintf(
            'Multiple credentials found for user `%s` and connector type `%s`. A user should only have one set of credentials per connector type.',
            $user->id,
            $connectorType->slug,
        ));
    }

    public function render(Request $request): JsonResponse
    {
        return new JsonResponse(
            ['message' => $this->getMessage()],
            Response::HTTP_UNPROCESSABLE_ENTITY,
        );
    }
}
