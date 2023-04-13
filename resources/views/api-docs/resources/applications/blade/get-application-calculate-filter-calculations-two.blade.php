<pre>
<code>
{
    "data": {
        "type": "applications",
        "id": "2",
        "attributes": {
            ...
        },
        "relationships": {
            ...
            "calculation": {
                "data": {
                    "type": "calculations",
                    "id": "2"
                }
            },
            ...
        }
    },
    "included": [
        {
            "type": "calculations",
            "id": "2",
            "attributes": {
                "application-type": "Consumer - Individual",
                "loan-amount": "10000",
                "primary-applicant-id": "1",
                "primary-applicant-type": "people"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "2"
                    }
                }
            }
        }
    ]
}
</code>
</pre>