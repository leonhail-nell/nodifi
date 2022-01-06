<?php

use App\Models\Application\Term;
use App\Models\Application\TermGroup;
use Illuminate\Database\Seeder;

class TermsAndConditionContent extends Seeder
{
    /**
     * Before running this seed please make sure that its the correct content
     * of terms and condtion for the tenant.
     */
    private $terms = [
        'plenti-submission-terms-1' => [
            'I have read and agree to the Terms and Conditions, and Privacy Statement and Electronic Communications Consent. If I am not eligible for a quote, I agree that my personal information may be referred to a third party who may be able to assist me with a loan. Plenti may be paid a commission for this referral',
            'I confirm that I have obtained my client’s authority for Plenti Pty Limited to act as their agent and contact a credit reporting body on their behalf to access their credit report',
            'I have read and accept the combined Credit Guide & Quote',
            'I have explained the operation of the balloon payment option to my client and confirm it meets their requirements and objectives',
        ],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        foreach ($this->terms as $group => $content) {
            $termGroup = $this->createTermGroup($group);

            foreach ($content as $c) {
                $term = new Term;
                $term->content = $c;
                $term->save();
                $termGroup->terms()->attach($term);
                $termGroup->save();
            }
        }
    }

    private function createTermGroup($slug)
    {
        $termGroup = new TermGroup;
        $termGroup->slug = $slug;
        $termGroup->save();

        return $termGroup;
    }
}
