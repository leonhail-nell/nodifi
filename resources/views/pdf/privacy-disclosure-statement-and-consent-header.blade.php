@extends('pdf.shared.header-layout')

@section('left')
    @if($logoPath)
        <img class="width-auto" style="height: 24px;" src="@inlinedImage($logoPath)" />
    @endif
@endsection

@section('right')
    <div class="font-bold color-gray text-right" style="font-size: 16px;">Privacy Disclosure Statement<br />and Consent</div>
@endsection
