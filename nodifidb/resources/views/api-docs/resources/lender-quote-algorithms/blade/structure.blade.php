<div class="table-wrapper overflow-auto  mb-5">
    <div class="table-responsive">
        <table class="table table-striped table-sm v-align-top">
            <thead>
                <tr>
                    <th>Lender Quote Alorithm Slugs</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $data['reference-resource-values']['lender-slugs'] as $slug )
                    <tr>
                        <td><span class="lender-slug"><code>{{ $slug }}</code></span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
