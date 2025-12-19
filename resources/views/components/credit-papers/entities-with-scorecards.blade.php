<section id="toc-entities-with-scorecards" class="business-data">
    @foreach($entities as $entity)
        @php
            $details = $entityDetails->get($entity->id);
        @endphp

        @continue(blank($details))

        @continue(! $details->shouldDisplayData())

        <div class="section-header">
            <p>Details</p>
            <h1 id="toc-entities-with-scorecards-{{ $entity->id }}">{{ $entity->display_name }}</h1>
        </div>

        @if ($details->details)
            <strong>
                @if($entity->kind->name === 'Trust')
                    {{ $entity->trust_type ?? 'Trust' }}
                @elseif($entity->kind->name === 'Individual' && $entity->is_sole_trader)
                    Individual - Sole Trader
                @else
                    {{ $entity->kind->name ?? 'Company' }}
                @endif
            </strong>
            <br />

            @if ($entity->abn_number || $entity->acn_number || ($entity->abn && $entity->is_sole_trader))
                <p>
                    <span class="text-muted">
                        @if ($entity->abn_number || $entity->abn) ABN: {{ \App\Values\Abn::make($entity->abn_number ?? $entity->abn)->formatted }} @endif
                        @if ($entity->abn_number || $entity->abn|| $entity->acn_number) &nbsp; @endif
                        @if ($entity->acn_number) ACN: {{ \App\Values\Acn::make($entity->acn_number)->formatted }} @endif
                    </span>
                </p>
            @endif

            <dl class="row">
                @if ($entity->email)
                    <div class="col-3 mb-3">
                        <dt>Email</dt>
                        <dd>{{ $entity->email }}</dd>
                    </div>
                @endif

                @if ($entity->mobile_phone)
                    <div class="col-3 mb-3">
                        <dt>Phone Number</dt>
                        <dd>{{ \App\Values\AustralianPhoneNumber::make($entity->mobile_phone)->formatted() }}</dd>
                    </div>
                @endif

                @if ($entity->anzsic_code)
                    <div class="col-12 mb-3">
                        <dt>Industry</dt>
                        <dd>{{ $entity->anzsic_code->toDescription() }}</dd>
                    </div>
                @endif

                @if ($entity->current_address && $entity->current_address->fullAddress())
                    <div class="col-12 mb-3">
                        <dt>Primary Business Location</dt>
                        <dd>{{ $entity->current_address->fullAddress() }}</dd>
                    </div>
                @endif

                @if ($entity->date_registered_abn || $entity->abn_registration_date)
                    <div class="col-3 mb-3">
                        <dt>ABN Registration Date</dt>
                        <dd>{{ ($entity->date_registered_abn ?? $entity->abn_registration_date)->format('d/m/Y') }}</dd>
                    </div>
                @endif

                @if ($entity->date_registered_gst || $entity->gst_registration_date)
                    <div class="col-3 mb-3">
                        <dt>GST Registration Date</dt>
                        <dd>{{ ($entity->date_registered_gst ?? $entity->gst_registration_date)->format('d/m/Y') }}</dd>
                    </div>
                @endif

                @if ($entity->website)
                    <div class="col-6 mb-3">
                        <dt>Website</dt>
                        <dd>{{ $entity->website }}</dd>
                    </div>
                @endif

                @if ($entity->notes)
                    <div class="col-12 mb-3">
                        <dt>Business Notes and Background</dt>
                        <dd>
                            {{ Str::of($entity->notes)->toHtmlString() }}
                        </dd>
                    </div>
                @endif
            </dl><!-- /.row -->
        @endif

        @if ($scorecard = $entity->financialScorecard())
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
