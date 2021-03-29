{
    "data": {
        ...
        "relationships": {
            ...
            "quote": {
                "data": [
                    {
                        "type": "quotes",
                        "id": "1"
                    }
                ],
                "links": {
                    "self": "http://tenant.domain.com.au/api/v1/applications/1/relationships/quote",
                    "related": "http://tenant.domain.com.au/api/v1/applications/1/quote"
                }
            }
            ...
        }
    },
    "included": [
        {
            "type": "quotes",
            "id": "1",
            "attributes": {
                "results": "{\"lenders\": ...}"
            },
            "relationships": {
                "source": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    },
                    "links": {
                        "self": "http://tenant.domain.com.au/api/v1/quotes/1/relationships/source",
                        "related": "http://tenant.domain.com.au/api/v1/quotes/1/source"
                    }
                }
            }
        }
    ]
}
