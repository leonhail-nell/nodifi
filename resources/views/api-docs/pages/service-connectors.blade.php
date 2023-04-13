<div class="section">
    <div class="item" id="introduction">
        <h3 class="item-title">Lender API Connectors</h3>

        <div class="item-content">
            <h4>Description</h4>
            <p>These lender connectors endpoints allow frontends to manage the credentials needed for Nodifi's lender
                integrations.</p>
            <p>The created connectors contain credentials that will be used when submitting applications to lenders from
                the Nodifi platform.</p>
            <p>At the moment, the authenticated user can only see/access/update connectors they own (i.e. connectors
                they have created themselves). This means when creating or accessing a connector, the authenticated
                user's ID must be supplied. In the future, this may be extended to allow users to access connectors
                owned by groups or sub-sers.</p>

            <h4>Endpoints</h4>

            <h5><code>GET /api/v1/run/connector-types</code></h5>
            <p>Get a list of all connector types.</p>

            <strong>Example:</strong>
            <pre class="px-3 py-2">
curl \
    --location \
    --request GET 'https://[base_uri]/api/v1/run/connector-types' \
    --header 'Authorization: Bearer [auth_token]' \
    --header 'Content-Type: application/json' \
    --header 'Accept: application/json'
</pre>

            <strong>Request Body:</strong>
            <p>No request body.</p>

            <strong>Response Body:</strong>
            <pre class="px-3 py-2">
{
    "data": [
        {
            "id": "1",
            "name": "Now Finance Submission - Personal",
            "description": "Submit a Now Finance personal finance application",
            "slug": "connector-submission-personal-now-finance"
        }
    ]
}
</pre>

            <h5><code>GET /api/v1/run/connectors</code></h5>
            <p>Get a list of the supplied users' connectors.</p>

            <strong>Example:</strong>
            <pre class="px-3 py-2">
curl \
    --location --request GET 'https://[base_uri]/api/v1/run/connectors?users[]=8' \
    --header 'Authorization: Bearer [auth_token]' \
    --header 'Content-Type: application/json' \
    --header 'Accept: application/json'
</pre>

            <strong>Query Parameters:</strong>
            <p>
                <code>users[]</code><br/>
                The users to retrieve connectors for. At the moment, this should be a single item: The authenticated
                user's ID.
            </p>

            <strong>Response Body:</strong>
            <pre class="px-3 py-2">
{
    "data": [
        {
            "id": "4",
            "type": "connector-submission-asset-plenti",
            "owner-user-id": "8"
        },
    ]
}
</pre>

            <h5><code>POST /api/v1/run/connectors</code></h5>
            <p>Create a connector using a list of lender API credentials. The request body settings object will differ
                depending on what connector type the connector is being created for.</p>

            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                    <tr>
                        <th>Connector Type</th>
                        <th>Required Settings Fields</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>connector-submission-asset-plenti</td>
                        <td>{{ implode(', ', App\Lenders\Integrations\Plenti\Credentials\Asset::fields()) }}</td>
                    </tr>
                    <tr>
                        <td>connector-submission-personal-plenti</td>
                        <td>{{ implode(', ', App\Lenders\Integrations\Plenti\Credentials\Personal::fields()) }}</td>
                    </tr>
                    <tr>
                        <td>connector-submission-personal-now-finance</td>
                        <td>{{ implode(', ', App\Lenders\Integrations\NowFinance\Credentials\Personal::fields()) }}</td>
                    </tr>
                    <tr>
                        <td>connector-submission-personal-society-one</td>
                        <td>{{ implode(', ', App\Lenders\Integrations\SocietyOne\Credentials\Unsecured::fields()) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>

            <strong>Example:</strong>
            <pre class="px-3 py-2">
curl \
    --location --request POST 'https://[base_uri]/api/v1/run/connectors' \
    --header 'Authorization: Bearer [auth_token]' \
    --header 'Content-Type: application/json' \
    --header 'Accept: application/json' \
    --data-raw '{
        "connector-type": "connector-submission-asset-plenti",
        "settings": {
            "partner-id": "this_is_a_secret",
            "broker-email": "example@nodifi.com.au"
        },
        "users": ["8"]
    }'
</pre>

            <strong>Request Body:</strong>
            <pre class="px-3 py-2">
{
    "connector-type": "connector-submission-asset-plenti",
    "settings": {
        "partner-id": "this_is_a_secret",
        "broker-email": "example@nodifi.com.au"
    },
    "users": ["8"]
}
</pre>

            <strong>Response Body:</strong>
            <pre class="px-3 py-2">
{
    "data": {
        "id": "20",
        "type": "connector-submission-asset-plenti",
        "owner-user-id": "8"
    }
}
</pre>

            <h5><code>PATCH /api/v1/run/connectors/{id}</code></h5>
            <p>Update a connector using a list of lender API credentials. The request body settings object will differ
                depending on what connector type the connector is being created for (This works exactly the same as
                creating connectors).</p>

            <strong>Example:</strong>
            <pre class="px-3 py-2">
curl
    --location --request PATCH 'https://[base_uri]/api/v1/run/connectors/[id]' \
    --header 'Authorization: Bearer [auth_token]' \
    --header 'Content-Type: application/json' \
    --header 'Accept: application/json' \
    --data-raw '{
        "settings": {
            "partner-id": "this_is_a_secret_updated",
            "broker-email": "example_updated@nodifi.com.au"
        }
    }'
</pre>

            <strong>Request Body:</strong>
            <pre class="px-3 py-2">
{
    "settings": {
        "partner-id": "this_is_a_secret_updated",
        "broker-email": "example_updated@nodifi.com.au"
    }
}
</pre>

            <strong>Response Body:</strong>
            <p>No response body.</p>
        </div>
    </div>
</div>
