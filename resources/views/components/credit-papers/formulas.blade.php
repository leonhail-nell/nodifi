<section id="toc-formulas" class="formulas">
    <div class="section-header mb-0">
        <p>Lookup</p>
        <h1>Formulas</h1>
    </div>

    <br/>

    @foreach($formulaChunks as $formulaChunk)
        <div class="row" style="margin-bottom: 5px;">
            @foreach($formulaChunk as $formula)
                <div class="col-6">
                    <strong>{{ $formula->title }}</strong>
                    <br/>
                    <span class="small text-muted">{{ $formula->subtitle }}</span>

                    <p>{{ $formula->formula }}</p>
                </div>
            @endforeach
        </div>
    @endforeach
</section><!-- /.formulas -->
