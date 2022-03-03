<?php

namespace App\Initialisers;

use App\Events\Application\Created;
use App\Models\Application\Application;
use App\Nodifi\Service;
use App\Nodifi\Services\AppTemplateService;
use App\Nodifi\Services\CalculateService;
use Illuminate\Support\Facades\Event;

abstract class ApplicationInitialiser
{
    protected Application $application;

    /** @var array<string, mixed> */
    protected array $applicant = [];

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
        $this->calculate();

        if (! empty($this->loan)) {
            $this->application->loan->update($this->loan);
        }

        if (! empty($this->applicant)) {
            $this->application->primaryApplicant()->update($this->applicant);
        }

        Event::dispatch(new Created($this->application, []));

        if (! empty($this->sub)) {
            $this->application->sub()->update($this->sub);
        }

        // Ensure that we load the created relationships to avoid requerying later
        $this->application->load('loan', 'people', 'sub', 'calculation');

        return $this->application;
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
        $this->applicant = $attributes;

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
}
