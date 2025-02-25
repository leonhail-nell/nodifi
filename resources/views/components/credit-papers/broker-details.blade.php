<section id="toc-broker-details">
    <div class="section-header">
        <p>Contact</p>
        <h1>Broker Details</h1>
    </div>

    @foreach($brokers as $brokerChunk)
        <div class="row">
            @foreach($brokerChunk as $broker)
                <div class="col-6">
                    <p>
                        <strong>{{ $broker->name }}</strong>
                    </p>
                    <p>
                        @if($broker->phone) {{ \App\Values\AustralianPhoneNumber::make($broker->phone)->formatted() }} <br/> @endif
                        @if($broker->email) {{ $broker->email }}@endif
                    </p>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="row" style="margin-top: 2em;">
        <div class="col-6">
            <p>
                <strong>{{ $group?->name }}</strong>
            </p>
            <p>
                @if($group?->phone) {{ \App\Values\AustralianPhoneNumber::make($group->phone)->formatted() }} <br/> @endif
                @if($group?->email) {{ $group->email }} <br/>@endif
                @if($group?->address) {{ $group->address ?: '-' }} @endif
            </p>
            <p>
                @if($group?->abn) ABN {{ \App\Values\Abn::make($group->abn)->formatted }} @endif
            </p>
        </div>
    </div>
</section><!-- /.broker-details -->
