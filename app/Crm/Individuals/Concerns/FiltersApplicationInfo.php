<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait FiltersApplicationInfo
{
    protected function applyWithLenderJoin(Builder $query): Builder
    {
        return $query->select('applications.*')
            ->leftJoin('loans', 'loans.application_id', '=', 'applications.id')
            ->leftJoin('lenders', 'lenders.id', '=', 'loans.actual_lender_id');
    }

    protected function applySearchByTerm(Builder $query, string $filter): Builder
    {
        $wildcardFilter = "%{$filter}%";

        return $query->where(function (Builder $query) use ($wildcardFilter) {
            $query->orWhereRaw('LOWER(applications.enquiry_reference) LIKE ?', [$wildcardFilter])
                ->orWhereRaw('LOWER(applications.description) LIKE ?', [$wildcardFilter])
                ->orWhereRaw('LOWER(applications.status) LIKE ?', [$wildcardFilter])
                ->orWhereRaw('LOWER(applications.name) LIKE ?', [$wildcardFilter])
                ->orWhereRaw('LOWER(lenders.name) LIKE ?', [$wildcardFilter])
                ->orWhereHas('businesses', fn (Builder $q) => $q
                    ->whereRaw('LOWER(business_legal_name) LIKE ?', [$wildcardFilter])
                )
                ->orWhere(function (Builder $query) use ($wildcardFilter) {
                    $query->whereNull('applications.description')
                        ->where(function (Builder $sub) use ($wildcardFilter) {
                            $sub->whereHas('purchases', fn (Builder $q) => $q
                                ->whereRaw("LOWER(CONCAT(COALESCE(make, ''), ' ', COALESCE(model, ''), ' ', COALESCE(variant, ''))) LIKE ?", [$wildcardFilter])
                            )
                                ->orWhereHas('loan', fn (Builder $q) => $q
                                    ->whereRaw('actual_required_loan_amount LIKE ?', [$wildcardFilter])
                                    ->orWhereRaw('LOWER(personal_loan_reason) LIKE ?', [$wildcardFilter])
                                );
                        });
                });
        });
    }
}
