@extends('pdf.shared.footer-layout')

@extends('pdf.shared.footer-layout')

@section('right')
    <p class="color-black text-sm font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
    <p class="color-black text-sm text-right">{{ $licenseeName }} | ABN {{ $licenseeAbn }} | {{ $currentDate }}</p>
@endsection
