<section class="cover" style="background-color: {{ $colour }}">
    @if ($logoUri)
        <div class="logo">
            <div>
                <img src="{{ $logoUri }}" />
            </div>
        </div>
    @endif

    <div class="title">
        <span class="cover-title">
            {{ $title }}
        </span>
        <span class="cover-subtitle">
            {{ $subtitle }}
        </span>
    </div><!-- /.title -->
</section><!-- /.cover -->
