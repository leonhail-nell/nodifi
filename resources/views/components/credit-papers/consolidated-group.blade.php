<section id="toc-consolidated-group" class="consolidated-group">
    <div class="section-header">
        <p>Details</p>
        <h1 id="toc-3">{{ $name }}</h1>
    </div>

    @if ($shouldDisplayScorecard)
        <p class="h2">Financial Scorecard</p>

        <x-credit-papers.financial-scorecard :scorecard="$scorecard" />
    @endif

    @if($shouldDisplayAnalysis)
        <x-credit-papers.financial-analysis :consolidated-group="$consolidatedGroup" :financial-analysis="$analysis" />
    @endif
</section><!-- /.consolidated-group -->
