<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\Exceptions;

use App\Models\Application\ConnectorType;
use Exception;

class CredentialsException extends Exception
{
    public static function noActiveCredentials(): self
    {
        return new static('No active credentials for the selected lender.');
    }

    public static function noSupportedConnectors(): self
    {
        return new static('The application cannot be submitted with any available connectors.');
    }

    public static function noApplicationOwner(): self
    {
        return new static('The application has no owner.');
    }

    public static function noDefaults(string $slug): self
    {
        return new static("There are no default credentials for `{$slug}`.");
    }

    public static function noDirectAccess(): self
    {
        return new static('Do not access lender credentials directly.');
    }

    public static function noDynamicProperties(): self
    {
        return new static('Setting of dynamic credential properties is disallowed.');
    }

    public static function noLenderQuoteAlgorithm(): self
    {
        return new static('The application is not associated with a lender quote algorithm.');
    }

    public static function noLenderSelected(): self
    {
        return new static('The application has not selected a lender.');
    }

    public static function undefinedProperty(string $property, string $class): self
    {
        return new static("The property `{$property}` does not exist on `{$class}`.");
    }

    public static function unassociatedType(): self
    {
        return new static('The connector does not have an associated type');
    }

    public static function unhandledConnectorType(ConnectorType $type): self
    {
        return new static("There is no credential for connector type `{$type->slug}`.");
    }

    public static function unhandledLenderQuoteAlgorithm(string $slug): self
    {
        return new static("There is no credential for lender quote algorithm `{$slug}`.");
    }
}
