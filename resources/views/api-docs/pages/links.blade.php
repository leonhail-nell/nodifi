<div class="section">

    <!-- 	<h2 class="section-title">Getting Started</h2> -->

    <!-- item -->

    <div class="item" id="introduction">

        <h3 class="item-title">Links</h3>

        <div class="item-content">

            <p>Links are full urls to a resource. They can either be <b>self</b> or <b>related</b>.</p>

            <h4 class="pb-3">Examples</h4>

            <span>Self Link (Resource)</span>

            <pre><code>
{
    "data": {
        "type": "applications",
        ...
        "links": {
            "self": "{{$api_url}}/applications/1"
        }
    },
}
            </code></pre>

            <span>Self Link (Related Resource)</span>

            <pre><code>
{
    "data": {
        "type": "applications"
        ...
        "relationships": {
            "group": {
                ...
                "links": {
                    "self": "{{$api_url}}/applications/1/relationships/group"
                }
            }
        },
        "included": [
            {
                "type": "groups"
                ...
                "relationships": {
                    "active-theme": {
                        ...
                        "links": {
                            "self": "{{$api_url}}/groups/1/relationships/active-theme"
                        }
                    }
                },
            }
        ]
    }
}
            </code></pre>

            <span>Related Link</span>

            <pre><code>
{
    "data": {
        "type": "applications"
        ...
        "relationships": {
            "group": {
                ...
                "links": {
                    "related": "{{$api_url}}/applications/1/group"
                }
            }
        },
        "included": [
            {
                "type": "groups"
                ...
                "relationships": {
                    "active-theme": {
                        ...
                        "links": {
                            "related": "{{$api_url}}/groups/1/active-theme"
                        }
                    }
                },
            }
        ]
    }
}
            </code></pre>

            <p>Going to either <b>self</b> or <b>related</b> links will each return a different result.</p>

            <span>Going to a Self / Related Link (One Relationship - Singular form e.g. applications/1/relationships/group)</span>

            <pre><code>

{
    "data": {
        "type": "groups",
        "id": "1",
        "attributes": { // included for related
            ...
        },
        "relationships": { // included for related
            ...
        }
    }
}

            </code></pre>

            <span>Going to a Self / Related Link (Multiple Relationship - Plural form e.g. applications/1/relationships/people)</span>

            <pre><code>

{
    "meta": {
        "page": {
            ...
        }
    },
    "links": {
        "first": {{$api_url}}/applications/1/relationships/people?page%5Bnumber%5D=1&page%5Bsize%5D=15",
        "last": {{$api_url}}/applications/1/relationships/people?page%5Bnumber%5D=1&page%5Bsize%5D=15"
    },
    "data": [
        {
            "type": "people",
            "id": "1",
            "attributes": { // included for related
                ...
            },
            "relationships": { // included for related
                ...
            }
        },
        {
            "type": "people",
            "id": "2",
            "attributes": { // included for related
                ...
            },
            "relationships": { // included for related
                ...
            }
        }
    ]
}

            </code></pre>

            <p>Response Payloads will <b>not</b> include these links by default. These can be included by adding a
                <code>links</code> param.
                You can also specify what kind of links to include by providing it a value, which can either be
                <code>self</code> or <code>related</code>.
            </p>

            <h4 class="pb-3">Examples</h4>

            <div class="table-responsive mb-5">

                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>Request</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="filter-example-request"><code>...?links</code></span></td>
                            <td><span class="filter-example-description">Include <b>all</b> links</span></td>
                        </tr>
                        <tr>
                            <td><span class="filter-example-request"><code>...?links=self</code></span></td>
                            <td><span class="filter-example-description">Include <b>self</b> links</span></td>
                        </tr>
                        <tr>
                            <td><span class="filter-example-request"><code>...?links=related</code></span></td>
                            <td><span class="filter-example-description">Include <b>related</b> links</span></td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>

    </div>



</div>