<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

abstract class FillApplicationStrategy
{
    use Makeable;

    public const SIMPLE_KYC = 'fill-application-strategy-simple-kyc';

    protected Application $application;

    public function __construct(protected string $applicationGuid, protected array $parameters)
    {
        Validator::validate($parameters, $this->rules());

        $this->application = tap(
            Application::with([
                'loan',
                'businesses',
                'people',
            ])->firstWhere('guid', $this->applicationGuid),
            function ($application) {
                throw_if(
                    is_null($application),
                    new Exception(sprintf('Application %s does not exist', $this->applicationGuid))
                );
            }
        );
    }

    abstract protected function strategy(): void;

    abstract protected function log(): void;

    abstract protected function rules(): array;

    public static function fromStrategy(string $fillStrategy, string $applicationGuid, array $parameters): FillApplicationStrategy
    {
        return match ($fillStrategy) {
            static::SIMPLE_KYC => App::make(SimpleKyc::class, [
                'applicationGuid' => $applicationGuid,
                'parameters' => $parameters,
            ]),
            default => throw new Exception('Fill application strategy does not exist.'),
        };
    }

    public function fill(): void
    {
        try {
            DB::transaction(function () {
                $this->strategy();

                $this->application->save();
            });
        } finally {
            $this->log();
        }
    }

    protected function getParameter(string $name): mixed
    {
        return Arr::get(
            $this->parameters,
            $name
        );
    }
}
