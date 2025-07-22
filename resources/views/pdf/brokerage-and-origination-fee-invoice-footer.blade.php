@extends('pdf.shared.footer-layout')

@section('left')
    <img class="width-auto" style="height: 24px;" src="@inlinedImage($logoPath)" />
@endsection

@section('right')
    <p class="color-black font-bold text-right">Tax Invoice</p>
    <p class="color-black font-normal text-right">Page @pageNumber of @totalPages</p>
@endsection
