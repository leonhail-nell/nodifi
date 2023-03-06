<h4 id="lenders">List of Lenders</h4>

<div class="table-wrapper overflow-auto  mb-5">
    <div class="table-responsive">
        <table class="table table-striped table-sm v-align-top">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Logo</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $data['reference-resource-values']['lenders'] as $lender )
                    <tr>
                        <td><span class="lender-name"><code>{{ $lender->name }}</code></span></td>
                        <td><span class="lender-slug">{{ $lender->slug }}</span></td>
                        <td><span class="lender-logo">{{ $lender->logo }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
