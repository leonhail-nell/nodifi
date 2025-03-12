<section id="toc-entity-structure" class="consolidated-group">
    <div class="section-header">
        <p>Overview</p>
        <h1>Business Structure</h1>
    </div>

    @if($primaryBorrowerRoleTree)
        <div class="section-header mb-1" style="page-break-before: auto;">
            <p>{{ $primaryBorrowerRoleTree->content->purpose }}</p>
        </div>
        <h2 class="mt-0">{{ $primaryBorrowerRoleTree->content->entityName }}</h2>
        <div class="structure-graphic avoid-break">
            <x-apex-tree :data="$primaryBorrowerRoleTree" />
        </div>
        @endif

        @foreach($otherStructuresRoleTree as $structure)
        <div class="section-header mb-1">
            <p>{{ $structure->content->purpose }}</p>
        </div>
        <h5 class="mt-0">{{ $structure->content->entityName }}</h5>
        <div class="structure-graphic avoid-break">
            <x-apex-tree :data="$structure" />
        </div>
    @endforeach
</section>
