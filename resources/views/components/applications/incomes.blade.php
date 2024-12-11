<div class="avoid-break page-break">
    <div>
        <h3 class="mb-3 mt-0">Current Income</h3>

        @foreach ($currentIncomes as $income)
            <x-applications.income :income="$income" />

            @if (! $loop->last)
                <hr class="mb-4 mt-4" />
            @endif
        @endforeach
    </div>

    <div class="strong bg-table-header p-3 mt-3">
        <dl class="row mb-0">
            <dd class="col-6">
                <div>Total Current Net Monthly Income</div>
            </dd>

            <dd class="col-6">
                <div class="text-right">{{ $totalMonthlyIncome->toDollars() }}</div>
            </dd>
        </dl>
    </div>

    @if ($previousIncomes->isNotEmpty())
        <div class="pt-4">
            <h3>Previous Employment</h3>

            @foreach ($previousIncomes as $income)
                <x-applications.income :income="$income" />

                @if (! $loop->last)
                    <hr class="mb-4 mt-4" />
                @endif
            @endforeach
        </div>
    @endif
</div>
