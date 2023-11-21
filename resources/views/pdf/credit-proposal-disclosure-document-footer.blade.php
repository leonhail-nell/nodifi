@extends('pdf.shared.footer-layout')

@section('left')
    <p>&nbsp;</p>
@endsection

@section('right')
    <p class="color-black font-bold text-right">Credit Proposal Disclosure Document</p>
    <p class="color-black font-normal text-right">Version control: {{ $document_version_control }}</p>
    <p class="color-black font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
@endsection
