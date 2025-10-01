@extends('pdf.shared.header-layout')

@section('left')
    @if($logoPath)
    <img src="@inlinedImage($logoPath)" style="width: 120px; height: 60px; object-fit: contain; object-position: left center; display: block;" />
    @endif
@endsection

@section('right')
    <div class="font-bold color-gray text-right" style="font-size: 16px;">Privacy Disclosure Statement<br />and Consent</div>
@endsection
