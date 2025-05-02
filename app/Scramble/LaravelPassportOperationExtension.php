<?php

declare(strict_types=1);

namespace App\Scramble;

use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\RequestBodyObject;
use Dedoc\Scramble\Support\Generator\Response;
use Dedoc\Scramble\Support\Generator\Schema;
use Dedoc\Scramble\Support\Generator\Types\IntegerType;
use Dedoc\Scramble\Support\Generator\Types\ObjectType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\RouteInfo;

class LaravelPassportOperationExtension extends OperationExtension
{
    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        if (str_starts_with($operation->path, 'oauth')) {
            $operation->setTags(['Authentication']);
        }

        // Path of the 'passport.token' route.
        if ($operation->path === 'oauth/token') {
            // Remove default Security if needed.
            $operation->addSecurity([]);

            // Add Request body.
            $operation->addRequestBodyObject(
                RequestBodyObject::make()
                    ->setContent('application/json', Schema::fromType(
                        (new ObjectType())
                            ->addProperty('client_id', (new IntegerType())->example(1032181549687349248))
                            ->addProperty('client_secret', new StringType())
                            ->addProperty('grant_type', (new StringType())->default('client_credentials'))
                            ->addProperty('scope', (new StringType())->example('first-scope second-scope third-scope'))
                            ->setRequired([
                                'client_id',
                                'client_secret',
                                'grant_type',
                                'scope',
                            ])
                    ))
                    ->required(true)
            );

            // Add success, error Responses.
            $operation->addResponse(
                Response::make(\Symfony\Component\HttpFoundation\Response::HTTP_OK)
                    ->setContent('application/json', Schema::fromType(
                        (new ObjectType())
                            ->addProperty('token_type', (new StringType())->default('Bearer'))
                            ->addProperty('expires_in', (new IntegerType())->setDescription('token lifetime in seconds'))
                            ->addProperty('access_token', new StringType())
                    ))
            );

            $passportExceptions = [
                \League\OAuth2\Server\Exception\OAuthServerException::invalidClient(new \GuzzleHttp\Psr7\ServerRequest($operation->method, $operation->path)),
                \League\OAuth2\Server\Exception\OAuthServerException::invalidCredentials(),
            ];

            foreach ($passportExceptions as $passportException) {
                $operation->addResponse(
                    Response::make($passportException->getHttpStatusCode())
                        ->description($passportException->getMessage())
                        ->setContent('application/json', Schema::fromType(
                            (new ObjectType())
                                ->addProperty('error', (new StringType())->default($passportException->getErrorType()))
                                ->addProperty('error_description', (new StringType())->default($passportException->getMessage()))
                                ->addProperty('message', (new StringType())->default($passportException->getMessage()))
                        ))
                );
            }
        }
    }
}
