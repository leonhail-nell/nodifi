<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\FillApplication\Exceptions\FillApplicationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

abstract class FillApplicationStrategy
{
    use Makeable;

    public const SIMPLE_KYC = 'fill-application-strategy-simple-kyc';

    public const EXISTING_SIMPLE_KYC = 'fill-application-strategy-existing-simple-kyc';

    protected Application $application;

    protected array $relationships = [
        'loan',
        'businesses',
        'people',
        'occupancies',
        'incomes',
    ];

    public function __construct(protected string $applicationGuid, protected array $parameters)
    {
        Validator::validate($parameters, $this->rules());

        // If the application is already loaded, don't load it again
        $this->application ??= Application::with($this->relationships)
            ->where('guid', $this->applicationGuid)
            ->firstOrFail();
    }

    public static function fromStrategy(
        string $fillStrategy,
        string $applicationGuid,
        array $parameters,
    ): FillApplicationStrategy {
        return match ($fillStrategy) {
            static::SIMPLE_KYC => App::make(SimpleKyc::class, [
                'applicationGuid' => $applicationGuid,
                'parameters' => $parameters,
            ]),
            static::EXISTING_SIMPLE_KYC => App::make(ExistingSimpleKyc::class, [
                'applicationGuid' => $applicationGuid,
                'parameters' => $parameters,
            ]),
            default => throw FillApplicationException::missingStrategy($fillStrategy),
        };
    }

    abstract protected function strategy(): void;

    abstract protected function log(): void;

    abstract protected function rules(): array;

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

    public function getApplication(): Application
    {
        return $this->application;
    }

    protected function getParameter(string $name): mixed
    {
        return Arr::get(
            $this->parameters,
            $name
        );
    }
}
