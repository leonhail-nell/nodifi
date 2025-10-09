@foreach($calculators as $owner)
    @foreach($owner->calculators as $calculator)
        @if ($calculator->isBusinessActivityStatement())
            <x-credit-papers.bas-profit-calculator
                :input="$calculator->input"
                :calculatorName="$calculator->name"
                :calculatorId="$calculator->id"
            />
        @endif

        @if ($calculator->isStatementOfPosition())
            <x-credit-papers.statement-of-position
                :input="$calculator->input"
                :calculatorName="$calculator->name"
                :calculatorId="$calculator->id"
            />
        @endif

        @if ($calculator->isPropertyDevelopmentFundingWorksheet())
            <x-credit-papers.property-development-funding-worksheet
                :input="$calculator->input"
                :calculatorName="$calculator->name"
                :calculatorId="$calculator->id"
            />
        @endif

        @if ($calculator->isWeightedAverageLeaseExpiry())
            <x-credit-papers.weighted-average-lease-expiry
                :input="$calculator->input"
                :calculatorName="$calculator->name"
                :calculatorId="$calculator->id"
            />
        @endif

        @if ($loop->last && $owner->pageBreak)
            <div class="page-break"></div>
        @endif
        
    @endforeach
@endforeach

