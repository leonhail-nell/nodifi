<?php

namespace Database\Seeders\DataMassage;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;

class FLX8952ExpandLeads extends Seeder
{
    public function run()
    {
        $this->getBuilder()->each(function (Application $application) {
            $lead = $application->leads->first();

            $this->updateLead($lead);

            App::make(LeadExpandService::class, [
                'data' => $application, false,
            ])->expandTo($lead);
        });
    }

    private function getBuilder(): Builder
    {
        $leadCondition = fn ($query) => $query
            ->whereNull('expanded')
            ->where('form', Form::tickNFlick()->value);

        return Resources::getModel('applications')
            ->with(['leads' => $leadCondition])
            ->whereHas('leads', $leadCondition)
            ->where('created_at', '>=', Date::now()->subDays(90));
    }

    private function updateLead(Lead $lead): void
    {
        $lead->update([
            'application_type' => $this->getApplicationType($lead),
        ]);
    }

    private function getApplicationType(Lead $lead): string
    {
        if ($lead->finance_for_business_purposes === 'Yes') {
            return 'Commercial - Sole Trader';
        }

        return 'Consumer - Individual';
    }
}
