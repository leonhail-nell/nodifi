<?php

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Traits\FinancialObjectsTotalCalculation;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class ApplicationInfoService extends Service
{
    use FinancialObjectsTotalCalculation;

    public Application $application;

    public ?Loan $loan;

    abstract protected function setResponseData();

    public function setMetaDataLinks(array $resources): array
    {
        $links = [];

        foreach ($resources as $type => $id) {
            $plural = Str::plural($type);
            $links[$type] = [
                'href' => getNodifiDataUrl().'/api/v1/'.$plural.'/'.$id,
                'meta' => [
                    'id' => $id,
                    'description' => 'Update the '.$plural.' resource',
                ],
            ];
        }

        return $links;
    }

    public function summarise(Arrayable $resource, array $fieldsToFetch = []): array
    {
        return collect($resource->toArray())
            ->kebabKeys()
            ->map(fn ($value) => is_float($value) ? bcmul('1', (string) $value, 2) : $value)
            ->when(! empty($fieldsToFetch), fn (Collection $fields) => $fields->only($fieldsToFetch))
            ->toArray();
    }

    public function totalCommission(array $fieldsToSum, string $prefix): array
    {
        $totalCommission = $this->getTotalCommission($this->loan, $fieldsToSum);

        return [$prefix.'-total-commission' => bcmul(1, $totalCommission, 2)];
    }

    public function getFinancePosition(): array
    {
        $totalIncome = $this->application->relatedPeople()->get()->mapWithKeys(function ($item) {
            $income = $this->getTotalMonthlyIncome($item->incomes()->has('kind')->get());

            return [$item->first_name.' '.$item->last_name => bcmul(1, $income, 2)];
        })->slice(0, 2)->toArray();

        $totalAssets = $this->getTotalAssetValue($this->application->assets()->has('kind')->get());
        $totalLiabilities = $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get());
        $totalNetPosition = ($totalAssets - $totalLiabilities);
        $commitment = data_get($this->loan, 'actual_monthly_payments') ?? 0;
        $generalExpense = $this->totalMonthlyGeneralExpenses();
        $financialExpense = $this->totalMonthlyFinancialExpenses();
        $totalSurplus = array_sum($totalIncome) - $financialExpense - $generalExpense - $commitment;

        return [
            'servicing' => [
                'total-income' => $totalIncome,
                'total-expenses' => [
                    'general-expense' => bcmul(1, $generalExpense, 2),
                    'financial-expense' => bcmul(1, $financialExpense, 2),
                ],
                'commitment' => bcmul(1, $commitment, 2),
                'total-surplus' => bcmul(1, $totalSurplus, 2),
            ],
            'asset-position' => [
                'total-assets' => bcmul(1, $totalAssets, 2),
                'total-liabilities' => bcmul(1, $totalLiabilities, 2),
                'total-net-position' => bcmul(1, $totalNetPosition, 2),
            ],
        ];
    }

    protected function runService()
    {
        /** @var \App\Models\Application\Application|null */
        $this->application = Application::with('loan')->where('guid', $this->data('data.application'))->firstOrFail();
        $this->loan = $this->application->loan;

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot run this service. You do not have access to this application.'
        );

        $this->setResponseData();
    }

    private function totalMonthlyGeneralExpenses(): float
    {
        return $this->getTotalMonthlyExpenses(
            $this->application->expenses()
                ->has('kind')
                ->doesnthave('liabilities')
                ->get()
        );
    }

    private function totalMonthlyFinancialExpenses(): float
    {
        return $this->getTotalMonthlyExpenses(
            $this->application->expenses()
                ->has('kind')
                ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                ->get()
        );
    }
}
