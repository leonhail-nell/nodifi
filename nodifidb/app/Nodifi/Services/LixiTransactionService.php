<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\TransformLixi;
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
        $this->ensureValidPayload();

        $this->famResources = collect();

        $this->application = (new TransformLixi($this->package, static::$request->user()))->toNodifi();

        $this
            ->associateApplicationResources()
            ->associateIncomeResources()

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
                    'array',
                    function ($attribute, $value, $fail) {
                        try {
                            $this->package = new LixiPackage($value);
                        } catch (Throwable $e) {
                            $fail($e->getMessage());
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
                ->mapWithKeys(function (LixiDataTransferObject $object) use ($resource) {
                    $data = $object->toNodifi();

                    if ($addressId = Arr::pull($data, 'address_id')) {
                        Arr::set($data, 'address_id', Arr::get($this->famResources, $addressId));
                    }

                    return [
                        $object->identifier() => $this->application->{$resource}()->create(
                            Resources::getModel($resource)::make()->forceFill($data)->toArray()
                        )->getKey(),
                    ];
                })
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

        return $this;
    }

    private function associateIncomeResources(): self
    {
        collect()
            ->merge($this->realEstateAssetIncome())
            ->merge($this->personalApplicantIncome())
            ->merge($this->companyApplicantIncome())
            ->each(function ($income) {
                $type = Arr::pull($income, 'incomeable_type');

                if ($id = Arr::pull($income, 'incomeable_id')) {
                    $id = Arr::get($this->famResources, $id);
                }

                if ($personId = Arr::pull($income, 'person_id')) {
                    $personId = Arr::get($this->famResources, $personId);
                }

                if ($addressId = Arr::pull($income, 'address_id')) {
                    Arr::set($income, 'address_id', Arr::get($this->famResources, $addressId));
                }

                // Create the income record
                $income = $this->application->incomes()->save(
                    Resources::getModel('incomes')::make()->forceFill($income)
                );

                // Associate it with the corresponding incomeable
                if ($type && $id) {
                    Resources::getModel($type)::make()->forceFill(['id' => $id])->incomes()->attach($income);
                }

                if ($personId) {
                    tap(Resources::getModel('people')->find($personId), function (Person $person) use ($income) {
                        $person->incomes()->attach($income);
                    });
                }
            });

        return $this;
    }

    private function realEstateAssetIncome(): Collection
    {
        if (! $this->package->application()->realEstateAsset) {
            return collect();
        }

        return collect($this->package->application()->realEstateAsset)
            ->whereKeyExists('rentalIncome')
            ->map->income()
            ->values();
    }

    private function personalApplicantIncome(): Collection
    {
        if (! $this->package->application()->personApplicant) {
            return collect();
        }

        return collect($this->package->application()->personApplicant)
            ->map->income()
            ->flatten(1)
            ->transform(function ($income) {
                /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany $employer */
                $employer = $this->package->resource(Arr::pull($income, 'employer_id'));

                /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson $contact */
                $contact = $this->package->resource(Arr::get($employer, 'contact.contactPerson.x_ContactPerson'));

                $kind = Income::tryFrom(Arr::get($income, 'kind_id'));

                $isPAYG = optional($kind)->isPAYGEmployment() ?: false;
                $isSelfEmployed = optional($kind)->isSelfEmployed() ?: false;

                return array_merge($income, [
                    'abn' => data_get($employer, 'ABN'),
                    'business_name' => $isSelfEmployed ? data_get($income, 'businessName') : null,
                    'contact_person_direct_mobile' => data_get($contact, 'contact.mobile.number'),
                    'employment_contact_phone' => data_get($employer, 'contact.officePhone.number'),
                    'employer_name' => $isPAYG ? data_get($employer, 'businessName') : null,
                    'employment_contact_person' => $isPAYG ? optional(data_get($contact, 'personName'))->name() : null,
                ]);
            });
    }

    private function companyApplicantIncome(): Collection
    {
        if (! $this->package->application()->companyApplicant) {
            return collect();
        }

        return collect($this->package->application()->companyApplicant)
            ->map->income()
            ->flatten(1);
    }
}
