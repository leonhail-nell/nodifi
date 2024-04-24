@php
    $scorecard = $consolidatedGroupScorecard;
@endphp

@if ($scorecard)
    <section id="toc-consolidated-group" class="consolidated-group">
        <div class="section-header">
            <p>Details</p>
            <h1 id="toc-3">{{ $name }}</h1>
        </div>

        <p class="h2">Financial Scorecard</p>

        @if ($shouldDisplayScorecard)
            <x-credit-papers.financial-scorecard :scorecard="$scorecard" />
        @endif

        {{-- TODO: This data does not yet exist on the Financial Scorecard data model. --}}
        {{-- @if ($creditPaper->report_data->structure->annualisedDataComments) --}}
        {{--     @include ('pdf.credit-paper.annualised-data-comments') --}}
        {{-- @endif --}}

        @if ($shouldDisplayAnalysis && $analysis = $scorecard->analysis)
            @include ('pdf.credit-paper.financial-analysis', [
                'scorecard' => $scorecard,
                'analysis' => $analysis
            ])
        @endif
    </section><!-- /.consolidated-group -->
@endif
