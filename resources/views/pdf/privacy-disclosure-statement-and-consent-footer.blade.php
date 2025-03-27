@extends('pdf.shared.footer-layout')

@section('left')
    @if($logoPath)
        <img class="width-auto" style="height: 24px;" src="{{ $logoPath }}" />
    @endif
@endsection

@section('right')
    <p class="color-black text-sm font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
    <p class="color-black text-sm text-right">{{ $partnerLegalEntityName }} | ABN {{ $partnerAbn }} | {{ $currentDate }}</p>
@endsection
