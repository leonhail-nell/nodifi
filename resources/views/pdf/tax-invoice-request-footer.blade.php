@extends('pdf.shared.footer-layout')

@section('left')
    <img class="width-auto" style="height: 24px;" src="{{ $logoPath }}" />
@endsection

@section('right')
    <p class="color-black font-bold text-right">Tax Invoice Request</p>
    <p class="color-black font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
@endsection
