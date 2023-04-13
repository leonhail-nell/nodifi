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
                ]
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
                    }
                }
            }
        }
    ]
}
