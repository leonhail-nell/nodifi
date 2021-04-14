<?php

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Http\Helpers\Business\TemplateHelpers;
use App\CalculationEngine\CalculationEngine;

class Convert
{
    public function __construct($to, $app_id, $app_1_id, $attributes = null)
    {
        // values passed from the front-end
        $this->to    = $to;
        $this->application_id = $app_id;
        $this->applicant_1_id = $app_1_id;
        $this->attributes = $attributes;
    }

    protected const PART_KIND_IDS_TO_REMOVE = [
        '3-2', // Applicant
        '3-6', // Non-Borrowing Spouse
        '3-7', // Partner
        '3-13' // Trustee
    ];

    protected const APPLICANT_PART_KIND_ID = '3-2';

    public function convertTo()
    {
        $app = Application::where('id', $this->application_id)->first();

        $this->dismantle($app);

        if ($app->loan()->exists()) {
            $loan = $app->loan()->first();
            $loan->kind_id = '2-5'; // Individual
            $loan->finance_for_business_purposes = 'No';
            $loan->save();
        }

        switch ($this->to) {
            case 'consumer-individual' :
                $people = $app->people();
                $person = $people->where('id', $this->applicant_1_id)->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $person, ['priority' => 1]);
            break;
            case 'consumer-joint' :
                $people = $app->people();
                $primary_applicant = $people->where('id', $this->applicant_1_id)->first();
                $secondary_applicant = $people->where('id', $this->attributes['applicant_2_id'])->first();
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $primary_applicant, ['priority' => 1]);
                TemplateHelpers::relateParts($app, self::APPLICANT_PART_KIND_ID, $loan, $secondary_applicant, ['priority' => 2]);
            break;
        }

        $this->calculate($app);

        return 'App converted successfully.';
    }

    /*
    Delete all parts that are of the following kinds:

		- Applicant
		- Non-Borrowing Spouse
		- Partner
		- Trustee

	We're basically dismantling any top-level applicant, partnership or trust structures. We don't dismantle companies as the entire company entity can be reassigned to a new role with all its sub structure in tact.
	*/
    public function dismantle($app)
    {
        $parts = $app->parts()->whereIn('kind_id', self::PART_KIND_IDS_TO_REMOVE);

        if ($parts->exists()) {
            foreach ($parts->get() as $part) {
                $part->delete();
            }
        }
    }

    public function calculate($app)
    {
        CalculationEngine::calculateValuesInApplication($app);
    }
}
