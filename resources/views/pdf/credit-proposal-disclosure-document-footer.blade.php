@extends('pdf.shared.footer-layout')

@section('right')
    <p class="color-black text-sm font-normal text-right">Page @pageNumber of @totalPages</p>
    <p class="color-black text-sm text-right">{{ $licenseeName }} | ABN {{ $licenseeAbn }} | {{ $currentDate }}</p>
@endsection
