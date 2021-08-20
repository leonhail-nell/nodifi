<div class="section">

    <div class="item" id="introduction">

        <h3 class="item-title">Meta</h3>

        <div class="item-content">

            <p>Meta are additional information on the record that's not required by the JSON:API Spec. (See more <a
                    href="https://jsonapi.org/format/#document-meta">here</a>)</p>

            <p>These can be found in different parts of a response payload. </p>

            <h4 class="item-title">GET (INDEX) Requests</h3>

            @include('api-docs.getting-started.meta-top-level')

            <p><span style="color:red">*</span> The meta information on this kind of request contains <b>page</b> information.</p>

            <h4 class="item-title">In a record's relationships property</h4>

            @include('api-docs.getting-started.meta-relationship-excluded')

            <p><span style="color:red">*</span> The meta information on this means that the data for a record's relationship is <b>excluded</b> (See more information <a href="resources#relationship-data__excluded">here</a>)</p>

            @include('api-docs.getting-started.meta-relationships-filtered')

            <p><span style="color:red">*</span> The meta information on this means that the data for a record's relationship is <b>filtered</b> (See more information <a href="resources#relationship-data__filtered">here</a>)</p>

            <h4 class="item-title">PATCH Requests</h3>

            @include('api-docs.getting-started.meta-update-strategy')

            <p><span style="color:red">*</span> This meta is used to determine how to update a record's relationships (See more information <a href="resources#relationship-update-strategies">here</a>)</p>

        </div>
    </div>
</div>