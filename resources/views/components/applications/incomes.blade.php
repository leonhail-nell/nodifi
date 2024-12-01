<div class="avoid-break page-break">
    <div class="mb-3">
        <p class="h3">Current Income</p>

        @foreach ($currentIncomes as $income)
            <x-applications.income :income="$income" />
        @endforeach
    </div>

    <div class="strong bg-table-header p-3 mb-4">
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
        <div class="pb-3">
            <p class="h3">Previous Employment</p>

            @foreach ($previousIncomes as $income)
                <x-applications.income :income="$income" />
            @endforeach
        </div>
    @endif
</div>
