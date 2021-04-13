<pre>
<code>
{
    "data": {
        "type": "applications",
        "id": "1",
        "attributes": {
            ...
        },
        "relationships": {
            ...
            "calculation": {
                "data": {
                    "type": "calculations",
                    "id": "1"
                }
            },
            ...
        }
    },
    "included": [
        {
            "type": "calculations",
            "id": "1",
            "attributes": {
                "application-type": "Consumer - Individual",
                "loan-type": "Asset Finance",
                "loan-amount": "55000",
                "primary-applicant-id": "1",
                "primary-applicant-type": "people"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                }
            }
        }
    ]
}
</code>
</pre>