<?php

namespace App\Nodifi;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Flex\Flow;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

abstract class ApplicationSubmitService extends Service
{
    public ?Application $application;

    public array $data;

    abstract protected function qualify();

    abstract protected function submit();

    protected function runService()
    {
        $this->setTarget();

        $this->validate();

        $this->application = Resources::getModel('applications')
            ->with('assisterSubmissions', 'leads')
            ->guid($this->data('data.application'));

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot submit this application. You do not own nor have access to this application.'
        );

        $this->qualify();

        $this->submit();
    }

    protected function validate()
    {
        Validator::make($this->data, [
            'application' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
            'target' => [
                'required',
                'rule' => 'in:'.implode(',', ApplicationTarget::toValues()),
            ],
            'assister' => [
                'required_if:target,'.ApplicationTarget::assister()->value,
                Rule::exists(Assister::class, 'slug'),
            ],
            'flow' => [
                'required_if:target,'.ApplicationTarget::assister()->value,
                Rule::exists(Flow::class, 'slug'),
            ],
            'lender' => [
                'required_if:target,'.ApplicationTarget::lender()->value,
                Rule::exists(LenderQuoteAlgorithm::class, 'slug'),
            ],
        ])->validate();

        return $this;
    }

    private function setTarget()
    {
        $this->data = $this->data('data');

        return data_set($this->data, 'target', ucfirst(current(explode('-', $this->name))));
    }
}
