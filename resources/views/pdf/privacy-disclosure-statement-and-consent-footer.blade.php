@extends('pdf.shared.footer-layout')

@section('left')
    @if($logoPath)
        <img class="width-auto" style="height: 24px;" src="@inlinedImage($logoPath)" />
    @endif
@endsection

@section('right')
    <p class="color-black text-sm font-normal text-right">Page @pageNumber of @totalPages</p>
    <p class="color-black text-sm text-right">{{ $partnerLegalEntityName }} | ABN {{ $partnerAbn }} | {{ $currentDate }}</p>
@endsection
