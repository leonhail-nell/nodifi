<section id="toc-contents">
    <div class="section-header">
        <p>Document</p>
        <h1>Contents</h1>
    </div>

    <ul class="toc">
        <li><a href="#toc-contents">Contents</a></li>

        @if($hasBrokerContactDetails)
            <li><a href="#toc-broker-details">Broker Contact Details</a></li>
        @endif

        @if($hasIntroduction)
            <li><a href="#toc-introduction">Purpose</a></li>
        @endif

        @if($hasClientOverview)
            <li><a href="#toc-client-overview">Client Overview</a></li>
        @endif

        @if ($hasConsolidatedGroup)
            <li><a href="#toc-consolidated-group">{{ $consolidatedGroupName }}</a></li>
        @endif

        @if ($hasEntityStructures)
            <li><a href="#toc-entity-structure">Business Structure</a></li>
        @endif

        @if ($hasProposedFacilities)
            <li><a href="#toc-proposed-facilities">Proposed Facilities</a></li>
        @endif

        @if ($hasBusinesses) 
            <li>
                <a href="#toc-business-details">Business Details</a>
                <ul>
                    @foreach($businessDetails as $details)
                        @continue(! ($details->shouldDisplayBusiness()))

                        <li><a href="#toc-business-details-{{ $details->id }}">{{ $businesses->find($details->id)?->name ?: 'Business' }}</a></li>
                    @endforeach
                </ul>
            </li>
        @endif

        @if ($hasAnnexures)
            <li>
                <a href="#toc-annexures">Annexures</a>

                <ul>
                    @if($hasCalculators)
                        @foreach($calculators as $owner)
                            @foreach($owner?->calculators as $calculator)
                                <li><a href="#toc-calculator-{{ $calculator->id }}">{{ $calculator->type }} for {{ $calculator->name }}</a></li>
                            @endforeach
                        @endforeach
                    @endif

                    @if ($hasPeople)
                        <li><a href="#toc-people">People</a></li>
                    @endif

                    @if ($hasFormulas)
                        <li><a href="#toc-formulas">Formulas</a></li>
                    @endif
                </ul>
            </li>
        @endif
    </ul>
</section>
