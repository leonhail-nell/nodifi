<?php

declare(strict_types=1);

namespace App\Nova\Actions;

use App\Enablement\Actions\GetCreditGuideData;
use App\Enablement\Data\PrivacyData;
use App\Enablement\Rules\Ruleset;
use App\Models\Application\Person;
use App\MyCRM\MyCrm;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Http\Requests\NovaRequest;

class ValidateBrokerSetup extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = 'Validate Broker Setup';

    public $withoutActionEvents = true;

    public function __construct(
        private GetCreditGuideData $getCreditGuideData,
        private MyCrm $mycrm,
    ) {}

    /**
     * Perform the action on the given models.
     *
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $data = $models->map(function ($model) {
            $error = null;
            $validator = null;
            $nodifiData = [];
            $myCrmData = [];

            try {
                if (! filled($model->defaultGroup)) {
                    return new MessageBag(['No default group.']);
                }

                $connector = $this->mycrm->onBehalfOfUser($myCrmId = (int) $model->mycrm_id);
                $myCrmData = $connector->brokers()->license($myCrmId);

                $nodifiData = PrivacyData::fromGroupAndPerson($model->defaultGroup, new Person(['email' => 'joe@bloggs.com.au', 'mobile_phone' => '0400000000']))->toArray();
                $rules = Ruleset::privacy();

                $data = [...$nodifiData, ...$this->getCreditGuideData->__invoke($model)->toArray()];
                $rules = [...$rules, ...Ruleset::creditGuide()];
                $validator = Validator::make($data, $rules);
            } catch (Exception $e) {
                $error = $e->getMessage();
            }

            return [
                'user' => $model,
                'data' => $nodifiData,
                'messages' => $messages = $validator?->messages()->all() ?? [],
                'mycrm' => $myCrmData,
                'e' => $error,
                'valid' => (! $error && ! count($messages)),
            ];
        });

        return Action::modal('modal-response', [
            'title' => 'Broker Setup',
            'html' => view('nova.broker-setup', ['data' => $data])->render(),
            'size' => '7xl',
            'cancelButtonText' => 'Close',
        ]);
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [];
    }
}
