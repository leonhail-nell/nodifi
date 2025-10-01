@extends('pdf.shared.footer-layout')

@section('left')
    @if($logoPath)
      <img src="@inlinedImage($logoPath)" style="width: 70px; height: 24px; object-fit: contain; object-position: left center; display: block;" />
    @endif
@endsection

@section('right')
    <p class="color-black text-sm font-normal text-right">Page @pageNumber of @totalPages</p>
    <p class="color-black text-sm text-right">{{ $partnerLegalEntityName }} | ABN {{ $partnerAbn }} | {{ $currentDate }}</p>
@endsection
