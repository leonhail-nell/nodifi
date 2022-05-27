<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;

class LixiTransactionService extends Service
{
    protected $name = 'lixi-transaction';

    protected $dispatchEvent = true;

    protected Application $application;

    protected LixiPackage $package;

    protected Collection $famResources;

    protected function runService(): void
    {
        $this
            ->ensureValidPayload()
            ->createApplication()
            ->associateApplicationResources()
            ->associateIncomeResources();

        $this->responseStatus = Response::HTTP_CREATED;
        $this->responseData = [
            'message' => 'Application successfully created',
            'application' => [
                'guid' => $this->application->guid,
            ],
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        try {
            Validator::make($this->data(), [
                'lixi' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        try {
                            $this->package = new LixiPackage($value);
                        } catch (Throwable $e) {
                            $fail('Please check your payload and try again.');

                            Log::warning("Could not parse Lixi package. {$e->getMessage()}", [
                                'request-id' => $this->requestId(),
                            ]);
                        }
                    },
                ],
            ])->validate();
        } catch (ValidationException $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                'errors' => $e->errors(),
            ]);

            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        }

        return $this;
    }

    private function createApplication(): self
    {
        $this->famResources = collect();

        $this->application = tap(Resources::getModel('applications')->make(), function (Application $application) {
            $application->owner()->associate(static::$request->user());
            $application->group()->associate(static::$request->user()->groups()->first());

            $application->save();
        });

        return $this;
    }

    private function associateResources(string $property, string $resource): self
    {
        $this->famResources = $this->famResources->union(
            collect(data_get($this->package->application(), $property))
                ->reject(fn (UniquelyIdentifiable $r) => is_null($r->identifier()))
                ->reject(fn (UniquelyIdentifiable $r) => $this->famResources->has($r->identifier()))
                ->mapWithKeys(fn (LixiDataTransferObject $object) => [
                    $object->identifier() => $this->application->{$resource}()->create($object->toNodifi())->getKey(),
                ])
        );

        return $this;
    }

    private function associateApplicationResources(): self
    {
        foreach ([
            ['address', 'addresses'],
            ['personApplicant', 'people'],
            ['companyApplicant', 'businesses'],
            ['liability', 'liabilities'],
            ['nonRealEstateAsset', 'assets'],
            ['realEstateAsset', 'assets'],
        ] as $resource) {
            $this->associateResources(...$resource);
        }

    private function associateIncomeResources(): self
    {
        $incomes = collect()
            ->merge($this->realEstateIncome())

        $this->application->incomes()->createMany($incomes->toArray());

        return $this;
    }

    private function realEstateIncome(): Collection
    {
        if (! $this->package->application()->realEstateAsset) {
            return collect();
        }

        return collect($this->package->application()->realEstateAsset)
            ->whereKeyExists('rentalIncome')
            ->map->income()
            ->transform(function ($income) {
                Arr::set($income, 'address_id', Arr::get($this->famResources, $income['address_id']));

                return $income;
            });
    }
}
