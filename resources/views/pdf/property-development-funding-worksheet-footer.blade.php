@extends('pdf.shared.footer-layout')

@section('left')
    <p class="meta" style="padding-left: 50px; font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;"><span class="font-bold">Property Development Funding Worksheet •</span> Generated {{ date('m/d/Y') }}</p>
@endsection

@section('right')
    <p class="page-count" style="font-size: 9px; line-height: 14px; margin: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', 'Noto Sans', 'Liberation Sans', Arial, sans-serif;">Page @pageNumber of @totalPages</p>
@endsection
