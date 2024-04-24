<section id="toc-entity-structure" class="consolidated-group left">
    <div class="section-header">
        <p>Overview</p>
        <h1>Business Structure</h1>
    </div>

    <div class="structure-graphic page-break">
        <p class="h2">Primary Borrower</p>
        <x-apex-tree :data="$primaryBorrowerRoleTree" />
    </div>

    @foreach($otherStructuresRoleTree as $structure)
        <div class="structure-graphic page-break">
            <p class="h2">{{ $structure->content->header }}</p>
            <x-apex-tree :data="$structure" />
        </div>
    @endforeach
</section>
