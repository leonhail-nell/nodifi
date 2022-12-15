<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Requests;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Validator;
use Sammyjo20\Saloon\Http\SaloonRequest;

abstract class LenderRequest extends SaloonRequest
{
    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;

        $this->validate();
    }

    abstract protected function payload(): array;

    protected function rules(): array
    {
        return [];
    }

    public function defaultData(): array
    {
        return $this->payload();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validate(): void
    {
        Validator::validate($this->payload(), $this->rules());
    }
}
