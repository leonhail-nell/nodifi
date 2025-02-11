<?php

namespace Tests\Feature\Postman\Application;

use PHPUnit\Framework\Attributes\Group;
use Tests\AssertApplication;
use Tests\Feature\Postman\Application\Resources\Address;
use Tests\Feature\Postman\Application\Resources\CreditCard;
use Tests\Feature\Postman\Application\Resources\Income;
use Tests\Feature\Postman\Application\Resources\Investment;
use Tests\Feature\Postman\Application\Resources\Person;
use Tests\Feature\Postman\Application\Resources\Savings;

#[Group('Postman')]
#[Group('Consumer')]
#[Group('Consumer-Joint')]
class ConsumerJointTest extends Application
{
    protected CreditCard $creditCard;

    protected Investment $investment;

    protected Savings $savings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->creditCard = new CreditCard();
        $this->investment = new Investment();
        $this->savings = new Savings();
    }

    public function makeApplicant(): void
    {
        $address = new Address();
        $address->id = $this->makeResource('addresses', 'address', []);

        for ($i = 0; $i < 2; $i++) {
            $applicant = new Person();
            $applicant->id = $this->makeResource('people', 'person', [
                'applicationId' => $this->application->id,
                'kindId' => '4-2',
            ]);
            $applicant->address = $address;

            $this->makeResource('occupancies', 'occupancy', [
                'addressId' => $address->id,
                'personId' => $applicant->id,
            ]);

            $previousId = $this->makeResource('addresses', 'address', []);
            $this->makeResource('occupancies', 'occupancy', [
                'endDate' => now()->subMonth()->toDateString(),
                'occupancySituation' => 'Previous',
                'addressId' => $previousId,
                'personId' => $applicant->id,
            ]);

            $applicant->incomes->push(tap(new Income(), function (Income $income) use ($applicant) {
                $income->id = $this->makeResource('incomes', 'income', [
                    'kindId' => '12-28',
                    'people' => [$applicant->id],
                ]);
            }));

            $this->applicants->push($applicant);
        }

        // The second joint applicant has two incomes
        $applicant->incomes->push(tap(new Income(), function (Income $income) use ($applicant) {
            $income->id = $this->makeResource('incomes', 'income', [
                'kindId' => '12-28',
                'people' => [$applicant->id],
            ]);
        }));
    }

    public function arrange(): void
    {
        $this
            ->arrangeApplication()
            ->arrangeInvestmentProperty()
            ->arrangeCreditCard()
            ->arrangeSavings()
            ->arrangeRent()
            ->arrangeReferences();
    }

    public function arrangeCreditCard(): self
    {
        $this->creditCard->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-11',
            'people' => [$this->applicants->first()->id],
        ]);

        $this->creditCard->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-3',
            'expenses' => [$this->creditCard->expense->id],
            'people' => [$this->applicants->first()->id],
        ]);

        return $this;
    }

    public function arrangeSavings(): self
    {
        $this->savings->asset->id = $this->makeResource('assets', 'asset', [
            'kindId' => '10-4',
            'people' => $this->applicants->pluck('id')->all(),
        ]);

        return $this;
    }

    public function arrangeRent(): self
    {
        $this->makeResource('expenses', 'expense', [
            'kindId' => '11-8',
            'people' => $this->applicants->pluck('id')->all(),
        ]);

        return $this;
    }

    public function arrangeReferences(): self
    {
        foreach ([
            ['6-5', '3-12', 'Friend'],
            ['6-5', '3-12', 'Friend'],
            ['6-4', '3-11', 'Landlord - Private'],
        ] as $template) {
            [$referenceKindId, $partKindId, $relationship] = $template;

            $addressId = $this->makeResource('addresses', 'address', []);
            $referenceId = $this->makeResource('references', 'reference', [
                'kindId' => $referenceKindId,
                'addressId' => $addressId,
                'relationship' => $relationship,
            ]);
            $this->makeResource('parts', 'part', [
                'kindId' => $partKindId,
                'parentType' => 'loans',
                'parentId' => $this->loan->id,
                'childType' => 'references',
                'childId' => $referenceId,
            ]);
        }

        return $this;
    }

    public function validateApplication(AssertApplication $application): void
    {
        $application->hasRelatedCount(6, 'addresses');
        $application->hasRelatedCount(2, 'people');
        $application->hasRelatedCount(2, 'assets');
        $application->hasRelatedCount(3, 'expenses');
        $application->hasRelatedCount(4, 'incomes');
        $application->hasRelatedCount(2, 'liabilities');
        $application->hasRelatedCount(4, 'occupancies');
        $application->hasRelatedCount(2, 'people');
        $application->hasRelatedCount(0, 'purchases');
        $application->hasRelatedCount(3, 'references');
        $application->hasRelatedCount(5, 'parts');

        $application->relationIs($this->actor->getKey(), 'owner');
        $application->relationIs($this->loan->id, 'loan');

        $application->hasRelation('calculation');

        $application->hasRelated([$this->investment->asset->id, $this->savings->asset->id], 'assets');
    }

    protected function arrangeApplication(): self
    {
        $this->loan->id = $this->makeResource('loans', 'loan', [
            'kindId' => '2-5',
        ]);

        $priority = 1;

        foreach ($this->applicants as $applicant) {
            $this->makeResource('parts', 'part', [
                'kindId' => '3-2',
                'parentType' => 'loans',
                'parentId' => $this->loan->id,
                'childType' => 'people',
                'childId' => $applicant->id,
                'priority' => $priority++,
            ]);
        }

        return $this;
    }

    protected function arrangeInvestmentProperty(): self
    {
        $this->investment->expense->id = $this->makeResource('expenses', 'expense', [
            'kindId' => '11-30',
            'people' => $applicants = $this->applicants->pluck('id')->all(),
        ]);

        $this->investment->liability->id = $this->makeResource('liabilities', 'liability', [
            'kindId' => '13-20',
            'expenses' => [$this->investment->expense->id],
            'people' => $applicants,
        ]);

        $this->investment->income->id = $this->makeResource('incomes', 'income', [
            'kindId' => '12-21',
            'people' => $applicants,
        ]);

        $this->investment->asset->id = $this->makeResource('assets', 'asset', [
            'kindId' => '10-14',
            'expenses' => [$this->investment->expense->id],
            'liabilities' => [$this->investment->liability->id],
            'people' => $applicants,
        ]);

        return $this;
    }
}
