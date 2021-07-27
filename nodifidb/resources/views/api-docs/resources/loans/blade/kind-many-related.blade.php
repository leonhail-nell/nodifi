<pre>
<code>
{
    "meta": {
        "page": {
            "current-page": 1,
            "per-page": 15,
            "from": 1,
            "to": 3,
            "total": 3,
            "last-page": 1
        }
    },
    "links": {
        "first": "{{$api_url}}/loans?page%5Bnumber%5D=1&page%5Bsize%5D=15",
        "last": "{{$api_url}}/loans?page%5Bnumber%5D=1&page%5Bsize%5D=15"
    },
    "data": [
	    {
            "type": "loans",
            "id": "1",
            "attributes": {
               ...
            },
            "relationships": {
                ...
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "2-2"
                    }
                }
            }
        },
        {
            "type": "loans",
            "id": "2",
            "attributes": {
               ...
            },
            "relationships": {
                ...
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "2-2"
                    }
                }
            }
        },
        {
            "type": "loans",
            "id": "3",
            "attributes": {
               ...
            },
            "relationships": {
                ...
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "2-2"
                    }
                }
            }
        }
    ]
}
</code>
</pre>