<section id="toc-entity-structure" class="consolidated-group">
    <div class="section-header">
        <p>Overview</p>
        <h1>Business Structure</h1>
    </div>

    @if($primaryBorrowerRoleTree)
        <div class="structure-graphic avoid-break">
            <p class="h2 mb-4">Primary Borrower</p>
            <x-apex-tree :data="$primaryBorrowerRoleTree" />
        </div>
    @endif

    @foreach($otherStructuresRoleTree as $structure)
        <div class="structure-graphic avoid-break">
            <p class="h2 mb-4">{{ $structure->content->header }}</p>
            <x-apex-tree :data="$structure" />
        </div>
    @endforeach
</section>
