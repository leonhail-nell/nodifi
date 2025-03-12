<section id="toc-business-details" class="business-data">
    <div class="section-header">
        <p>Details</p>
        <h1>Business Details</h1>
    </div>

    @foreach($businessDetails as $details)
        @php
            $business = $businesses->find($details->id);
        @endphp

        @continue(blank($business))

        @continue(! $details->shouldDisplayBusiness())

        <h2 id="toc-business-details-{{ $business->id }}">{{ $business->display_name }}</h2>

        @if ($details->details)
            <strong>
            @if($business->kind->name === 'Trust')
                {{ $business->trust_type ?? 'Trust' }}
            @else
                {{ $business->kind->name ?? 'Company' }}
            @endif
            </strong>
            <br />

            @if ($business->abn_number || $business->acn_number)
                <p>
                    <span class="text-muted">
                        @if ($business->abn_number) ABN: {{ \App\Values\Abn::make($business->abn_number)->formatted }} @endif
                        @if ($business->abn_number || $business->acn_number) &nbsp; @endif
                        @if ($business->acn_number) ACN: {{ \App\Values\Acn::make($business->acn_number)->formatted }}</span> @endif
                </p>
            @endif

            <dl class="row">
                @if ($business->anzsic_code)
                    <div class="col-12 mb-3">
                        <dt>Industry</dt>
                        <dd>{{ $business->anzsic_code->toDescription() }}</dd>
                    </div>
                @endif

                @if ($business->current_address && $business->current_address->fullAddress())
                    <div class="col-12 mb-3">
                        <dt>Primary Business Location</dt>
                        <dd>{{ $business->current_address->fullAddress() }}</dd>
                    </div>
                @endif

                @if ($business->date_registered_abn)
                    <div class="col-3 mb-3">
                        <dt>ABN Registration Date</dt>
                        <dd>{{ $business->date_registered_abn->format('d/m/Y') }}</dd>
                    </div>
                @endif

                @if ($business->date_registered_gst)
                    <div class="col-3 mb-3">
                        <dt>GST Registration Date</dt>
                        <dd>{{ $business->date_registered_gst->format('d/m/Y') }}</dd>
                    </div>
                @endif

                @if ($business->website)
                    <div class="col-6 mb-3">
                        <dt>Website</dt>
                        <dd>{{ $business->website }}</dd>
                    </div>
                @endif

                @if ($business->notes)
                    <div class="col-12 mb-3">
                        <dt>Business Notes and Background</dt>
                        <dd>
                            {{ Str::of($business->notes)->toHtmlString() }}
                        </dd>
                    </div>
                @endif
            </dl><!-- /.row -->
        @endif

        @if ($scorecard = $business->financialScorecard())
            @if ($details->financialScorecard)
                <p class="h2">Financial Scorecard</p>

                <x-credit-papers.financial-scorecard :scorecard="$scorecard->input" />
            @endif

            @if ($details->financialAnalysis && $analysis = $scorecard->analysis)
                <x-credit-papers.financial-analysis :financialAnalysis="$scorecard->analysis" />
            @endif
        @endif
        <div class="page-break">
        </div>
    @endforeach
</section><!-- /.business-data -->
