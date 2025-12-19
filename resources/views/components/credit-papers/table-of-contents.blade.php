<section id="toc-contents">
    <div class="section-header">
        <p>Document</p>
        <h1>Contents</h1>
    </div>

    <ul class="toc">
        <li><a href="#toc-contents">Contents</a></li>

        @if($hasBrokerContactDetails)
            <li><a href="#toc-broker-details">Broker Details</a></li>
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
            <li><a href="#toc-entity-structure">Structure</a></li>
        @endif

        @if ($hasProposedFacilities)
            <li><a href="#toc-proposed-facilities">Proposed Facilities</a></li>
        @endif

        @if ($hasDetails)
            <li>
                <a href="#toc-entities-with-scorecards">Details</a>
                <ul>
                    @foreach($entities as $entity)
                        @php
                            $details = $businessDetails->firstWhere('id', $entity->id);
                        @endphp

                        @continue(! $details || ! $details->shouldDisplayData())

                        <li><a href="#toc-entities-with-scorecards-{{ $entity->id }}">{{ $entity->display_name ?: 'Entity' }}</a></li>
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
