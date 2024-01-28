@extends('pdf.shared.footer-layout')

@section('left')
<p class="color-black text-sm font-normal"><span class="font-bold">Business Activity Statement Calculator •</span> Generated {{ date('m/d/Y') }}</p>
@endsection

@section('right')
    <p class="color-black text-sm font-normal text-right">Page <span class="page"></span> of <span class="topage"></span></p>
@endsection

