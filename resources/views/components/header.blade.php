<!-- START header -->
<div class="row">
    <div class="col-6" style="height: 70px;">
        @if ($logo)
            <img style="width: 165px; height: 70px; object-fit: contain; object-position: left center; display: block;" src="@inlinedImage($logo)" />
        @endif
    </div>

    <div class="col-6">
        <h1 class="text-right strong mb-0 mt-2 one-line" style="text-transform: none;">{{ $title }}</h1>
    </div>
</div>
<!-- END header -->
