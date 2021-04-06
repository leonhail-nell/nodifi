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
                    "self": "http://tenant.domain.com.au/api/v1/quote-settings/1/relationships/quote",
                    "related": "http://tenant.domain.com.au/api/v1/quote-settings/1/quote"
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
                        "type": "quote-settings",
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
