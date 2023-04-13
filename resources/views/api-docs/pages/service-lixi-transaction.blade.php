<div class="section">
    <div class="item">
        <h3 class="item-title">Lixi Transaction</h3>
        <div class="item-content">
            <h4>Description</h4>
            <p>
                The Lixi Transaction service accepts valid <a href="https://lixi.org.au/" target="_blank">Lixi Package</a> data and creates corresponding Nodifi resources.<br><br>
                It is important to note that the request user must have permission to read all users and their groups for this endpoint. Therefore, the request user must either be an admin or - preferably - a tenant app manager.
            </p>

            <h4>Supported transaction types</h4>

            <div class="table-responsive mt-4 mb-5">
                <table class="table table-striped table-sm">
                    <colgroup>
                        <col style="width:5%" />
                        <col style="width:55%" />
                        <col style="width:30%" />
                        <col style="width:10%" />
                    </colgroup>
                    <thead>
                        <tr>
                            <th colspan="2">Standard</th>
                            <th>Supported Version</th>
                            <th>Specification</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <a name="supported-transaction-cal"></a>
                                <span class="type"><code>CAL</code></span>
                            </td>
                            <td><span class="type">LIXI2 Credit Applications for Australia Standard </span></td>
                            <td><span class="resource-description">>= <a href="https://lixi.org.au/lixi-standard/lixi-cal-2_6_35-standard/" target="_blank">2.6.35</a>, <= <a href="https://lixi.org.au/lixi-standard/lixi-cal-2_6_49-standard/" target="_blank">2.6.49</a></span></td>
                            <td><a href="https://lixi.org.au/lixi-standard/credit-applications-for-australia-cal/" target="_blank">View</a></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">
                                For each transaction type, the minimum is the lowest supported version. The maximum value is the maximum <em>tested</em> supported version. Newer versions that are backwards-compatible, in accordance with the Lixi <a href="https://lixi.org.au/lixi2-deprecation-strategy/" target="_blank">deprecation strategy</a> may also be supported.</td>
                            </td>
                    </tfoot>
                </table>
            </div>

            @include('api-docs.bits.resource-headers', [
                'data' =>  [
                    'headers' => [
                        [
                            'header' => 'X-Request-ID',
                            'value' => '{string|null}',
                            'description' => <<<HTML
                                <span class="type">A unique request Identifier for the transaction request.</span><br>
                                <span class="resource-description">If empty, a <a href="https://datatracker.ietf.org/doc/html/rfc4122#section-4.4" target="_blank">UUIDv4</a> string will be generated and returned in the response.</span>
                            HTML,
                        ],
                    ],
                ],
            ])

            <h4>Request body</h4>

            <div class="table-responsive mt-4 mb-5">
                <table class="table table-striped table-sm">
                    <colgroup>
                        <col style="width:20%" />
                        <col style="width:50%" />
                        <col style="width:10%" />
                        <col style="width:10%" />
                        <col style="width:10%" />
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Default</th>
                            <th>Required</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="type"><code>lixi</code></span></td>
                            <td>
                                <span class="resource-description">
                                    A Lixi <code>Package</code> object, containing a <a href="#supported-transaction-cal">supported</a> <code>CAL</code> transaction object.</span>
                            </td>
                            <td><code>object</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email</code></span></td>
                            <td>
                                <span class="resource-description">
                                    The Lixi <code>Package</code> object <i>may</i> contain a <code>Content.Application.SalesChannel.LoanWriter</code> object with a <code>Contact.@Email</code> value that corresponds to the email address of an Nodifi user.<br><br>
                                    If this field is missing, the <code>@Email</code> does not belong to an active user, and a valid <code>Content.Application.SalesChannel.Introducer</code> is not present, the request will be rejected with a <code>422 Unprocessable Entity</code> response.<br><br>
                                    <a href="#application-type-identification">See below</a> for more on application type identification.
                                </span>
                            </td>
                            <td><code>string</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID</code></span></td>
                            <td>
                                <span class="resource-description">
                                    The Lixi <code>Package</code> object <i>may</i> contain a <code>Content.Application.SalesChannel.Introducer</code> object with an <code>@IntroducerID</code> value that corresponds to the email address of an Nodifi user.<br><br>
                                    If this field is missing, the <code>@IntroducerID</code> does not belong to an active user, and a valid <code>Content.Application.SalesChannel.LoanWriter</code> is not present, the request will be rejected with a <code>422 Unprocessable Entity</code> response.<br><br>
                                    <a href="#application-type-identification">See below</a> for more on application type identification.
                                </span>
                            </td>
                            <td><code>string</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>groups</code></span></td>
                            <td>
                                <span class="resource-description">
                                    Sets the group details for this application.<br>
                                </span>
                            </td>
                            <td><code>object</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>groups.id</code></span></td>
                            <td>
                                <span class="type">Sets the group that this application belongs to.</span><br>
                                <span class="resource-description">Must be a group that can own applications, and that the request user has access to.</span>
                            </td>
                            <td><code>integer</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>users</code></span></td>
                            <td>
                                <span class="resource-description">
                                    Sets the owner details for this application.<br>
                                </span>
                            </td>
                            <td><code>object</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>users.id</code></span></td>
                            <td>
                                <span class="type">Sets the user that this application belongs to.</span><br>
                                <span class="resource-description">Must be a user that the request user has access to.</span>
                            </td>
                            <td><code>integer</code></td>
                            <td>&ndash;</td>
                            <td>Yes</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>loans</code></span></td>
                            <td>
                                <span class="resource-description">
                                    Sets the loan details for this application.<br>
                                    When not specified, the application will default to a Consumer Asset application for an Individual applicant, irrespective of data passed in the Package payload.
                                </span>
                            </td>
                            <td><code>object</code></td>
                            <td>&ndash;</td>
                            <td>No</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>loans.kind</code></span></td>
                            <td>
                                <span class="type">Sets the loan kind for this application.</span><br>
                                <span class="resource-description">Must be a valid <a href="/api/docs/v1/resource-kinds">Loan Kind</a> identifier.</span>
                            </td>
                            <td><code>string|null</code></td>
                            <td><code>2-5</code></td>
                            <td>No</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>loans.type</code></span></td>
                            <td>
                                <span class="type">Sets the loan type for this application.</span><br>
                                <span class="resource-description">Must be a valid <a href="/api/docs/v1/values#value-list-loan_types">Loan Type</a>.</span>
                            </td>
                            <td><code>string|null</code></td>
                            <td><code>Asset Finance</code></td>
                            <td>No</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>loans.product</code></span></td>
                            <td>
                                <span class="type">Sets the loan product for this application.</span><br>
                                <span class="resource-description">Must be a valid <a href="/api/docs/v1/values#value-list-lead_purposes">Lead Purpose</a>.</span>
                            </td>
                            <td><code>string|null</code></td>
                            <td><code>Consumer Asset</code></td>
                            <td>No</td>
                        </tr>
                        <tr>
                            <td><span class="type"><code>loans.application_type</code></span></td>
                            <td>
                                <span class="type">Sets the application type for this application. Used only for Tick and Flick applications.</span><br>
                                <span class="resource-description">Must be a valid <a href="/api/docs/v1/values#value-list-application_types">Application Type</a>.</span>
                            </td>
                            <td><code>string|null</code></td>
                            <td><code>Consumer - Individual</code></td>
                            <td>No</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h4 id="application-type-identification">Identifying applications</h4>
            <p> An application in the Nodifi platform created from a Lixi Transaction will be considered either a Tick and Flick or Hybrid, depending on the presence of either the <code>Introducer</code> or <code>LoanWriter</code> <code>SalesChannel</code> object. </p>
            <ul>
                <li>
                    When <code>Introducer</code> is present, the <code>@IntroducerID</code> field must contain the email address of an active Nodifi user that the request user has permission to access.
                    <ul>
                        <li>The application will be considered a <b>Tick and Flick</b>.</li>
                    </ul>
                </li>
                <li>
                    When <code>LoanWriter</code> is present, the <code>Contact.@Email</code> field must contain the email address of an active Nodifi user that the request user has permission to access.
                    <ul>
                        <li>The application will be considered a <b>Hybrid</b>.</li>
                    </ul>
                </li>
            </ul>
            <p>When <i>both</i> the <code>Introducer</code> and <code>LoanWriter</code> objects are present, the <code>Introducer</code> will take precedence and the application will be considered a <b>Tick and Flick</b>.</p>

            <h4 id="failed-requests">Failed requests</h4>
            <p>
            All requests to the Lixi Transaction service will be tagged with an <code>X-Request-ID</code> HTTP header, which may be referenced in scenarios where requests return validation errors i.e. <code>422 Unprocessable Entity</code>.<br>
            You may supply an <code>X-Request-ID</code> header with your request, which will be preserved for the request. The request ID may be used for troubleshooting of tranaction requests.
            </p>

            <h4 id="resource-request">Sample Requests</h4>

            <div class="table-responsive mb-5">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Endpoint</th>
                            <th>Description</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Initialises an application for the given Lixi package</span></td>
                            <td><a class="btn btn-tertiary" href="#example-1">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Unsupported Lixi transaction version</span></td>
                            <td><a class="btn btn-tertiary" href="#example-2">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Unsupported Lixi transaction type</span></td>
                            <td><a class="btn btn-tertiary" href="#example-3">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Invalid property primitive type</span></td>
                            <td><a class="btn btn-tertiary" href="#example-4">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Invalid property Lixi object</span></td>
                            <td><a class="btn btn-tertiary" href="#example-5">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Missing group identifier</span></td>
                            <td><a class="btn btn-tertiary" href="#example-6">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Missing user identifier</span></td>
                            <td><a class="btn btn-tertiary" href="#example-8">Go to Example</a></td>
                        </tr>
                        <tr>
                            <td><span class="resource-method">Post</span></td>
                            <td><span class="resource-endpoint"><code>run/lixi-transaction</code></span></td>
                            <td><span class="resource-description">Unauthorised group identifier</span></td>
                            <td><a class="btn btn-tertiary" href="#example-7">Go to Example</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h4>Examples</h4>

            <div class="example" id="example-1">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request')

                <p>Response status: <code>201 Created</code></p>
                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response')
                </p>
            </div>

            <div class="example" id="example-2">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-version-error')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-version-error')
                </p>
            </div>

            <div class="example" id="example-3">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-type-error')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-type-error')
                </p>
            </div>

            <div class="example" id="example-4">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-package-error')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-package-error')

                </p>
            </div>

            <div class="example" id="example-5">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-package-error-2')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-package-error-2')
                </p>
            </div>

            <div class="example" id="example-6">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-missing-group')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-missing-group')
                </p>
            </div>

            <div class="example" id="example-8">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-missing-user')

                <p>Response status: <code>422 Unprocessable Entity</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-missing-user')
                </p>
            </div>

            <div class="example" id="example-7">
                <h6><span class="example-method">Post</span> <code>run/lixi-transaction</code></span></h6>
                Request body:

                @include('api-docs.resources.services.lixi-transaction.request-with-unauthorised-group')

                <p>Response status: <code>403 Forbidden</code></p>

                <p>
                Response body:
                @include('api-docs.resources.services.lixi-transaction.response-with-unauthorised-group')
                </p>
            </div>
        </div>
    </div>
</div>

