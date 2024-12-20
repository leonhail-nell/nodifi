<div class="avoid-break">
    @foreach($references as $reference)
        <div class="row">
            <div class="col-12">
                <strong>{{ $reference->relationship ?? 'Unknown Reference' }}</strong>
            </div>

            <div class="col-4">
                <div>{{ $reference->name ?: 'Unnamed Reference' }}</div>

                @if (filled($reference->business_name))
                    <div class="text-muted">{{ $reference->business_name }}</div>
                @endif
            </div>

            <div class="col-4">
                <div>{{ \App\Values\AustralianPhoneNumber::make($reference->phone ?: '')->formatted() ?: 'No Phone Provided' }}</div>

                <div>{{ $reference->email ?: '' }}</div>
            </div>

            <div class="col-4">
                @if (filled($reference->address))
                    <div>{{ $reference->address->address_line_1 }}</div>
                    <div>{{ $reference->address->address_line_2 }}</div>
                @endif
            </div>
        </div>

        @if (! $loop->last)
            <hr class="mt-4 mb-4" />
        @endif
    @endforeach
</div>
