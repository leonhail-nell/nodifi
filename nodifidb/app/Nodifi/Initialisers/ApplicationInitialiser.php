<?php

namespace App\Nodifi\Initialisers;

use App\Events\Application\Created;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Occupancy;
use App\Nodifi\Service;
use App\Nodifi\Services\AppTemplateService;
use App\Nodifi\Services\CalculateService;
use Illuminate\Support\Facades\Event;

abstract class ApplicationInitialiser
{
    protected Application $application;

    /** @var array<string, mixed> */
    protected array $applicants = [];

    /** @var array<string, mixed> */
    protected array $currentOccupancy = [];

    protected Group $group;

    /** @var array<string, mixed> */
    protected array $loan = [];

    /** @var array<string, mixed> */
    protected array $sub = [];

    public static function make(Application $application): self
    {
        return new static($application);
    }

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function handle(): Application
    {
        $this->initialise();

        $this->beforeCreated();

        Event::dispatch(new Created($this->application, []));

        $this->afterCreated();

        $this->calculate();

        return $this->application;
    }

    public function withGroup(?Group $group): self
    {
        if ($group && $group->canOwnApps()) {
            $this->group = $group;
        }

        return $this;
    }

    /**
     * If you need to pass parameters to the loan resource, you
     * may do so by passing a key/value array of attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function withLoan(array $attributes = []): self
    {
        $this->loan = $attributes;

        return $this;
    }

    /**
     * Should you need to pass additional parameters to the person resource,
     * you may do so by passing a key/value array of attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function withApplicant(array $attributes = []): self
    {
        $this->applicants[] = $attributes;

        return $this;
    }

    /**
     * Should you need to pass additional parameters to the sub resource,
     * you may do so by passing a key/value array of attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function withSub(array $attributes = []): self
    {
        $this->sub = $attributes;

        return $this;
    }

    /**
     * Should you need to attach a current occupancy and related address,
     * you may do so by passing a key/value array of attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function withCurrentOccupancy(array $attributes = []): self
    {
        $this->currentOccupancy = $attributes;

        return $this;
    }

    /**
     * Initialise the application by deferring to the template service.
     */
    protected function initialise(): void
    {
        AppTemplateService::makeTemplate($this->application, $this->template());
    }

    /**
     * Run the calculate service for the application.
     */
    protected function calculate(): void
    {
        Service::$routeName = 'calculate';

        (new CalculateService([
            'data' => [
                'application-id' => $this->application->id,
            ],
        ], false))->run();
    }

    /**
     * Specify the application template that should be initialised.
     * By default, we'll use the base name of the current class.
     *
     * i.e. the template for App\Initialisers\ConsumerIndividual is ConsumerIndividual.
     */
    protected function template(): string
    {
        return class_basename(static::class);
    }

    /**
     * Logic to carry out before the application created event is fired.
     */
    protected function beforeCreated(): void
    {
        if (isset($this->group)) {
            $this->application->group()->associate($this->group);
        }

        if (! empty($this->loan)) {
            $this->application->loan->update($this->loan);
        }

        if (! empty($this->applicants)) {
            $initial = $this->applicants;

            $primary = array_shift($this->applicants);

            $this->application->people()->primaryApplicant()->update($primary);

            foreach ($this->applicants as $applicant) {
                $this->application->people()->create($applicant);
            }

            $this->applicants = $initial;
        }
    }

    /**
     * Logic to carry out after the application created event is fired.
     */
    protected function afterCreated():void
    {
        if (! empty($this->sub)) {
            $this->application->sub()->update($this->sub);
        }

        if (! empty($this->currentOccupancy)) {
            /** @var \App\Models\Application\Address $address */
            $address = $this->application->addresses()->create($this->currentOccupancy);

            /** @var \App\Models\Application\Occupancy $occupancy */
            $occupancy = $this->application->occupancies()->make([
                'occupancy_situation' => Occupancy::OCCUPANCY_CURRENT,
            ]);

            $occupancy->address()->associate($address);
            $occupancy->person()->associate($this->application->primaryApplicant());
            $occupancy->save();
        }
    }
}
