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
            Finance<br>
            Submission
        </span>
        <span class="cover-subtitle">
            Prepared for {{ $name }}
        </span>
    </div><!-- /.title -->
</section><!-- /.cover -->
