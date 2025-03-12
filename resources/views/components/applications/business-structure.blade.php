<!-- START business-structure -->
<div class="structure-graphic avoid-break">
    <div class="section-header mb-1" style="page-break-before: auto;">
        <p>{{ $title }}</p>
    </div>
    <h2 class="mt-0">{{ $name }}</h2>

    <x-apex-tree :data="$structure" />
</div>
<!-- END business-structure -->
