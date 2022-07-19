{
	"data": {
		"type": "applications",
		"id": "14",
		"attributes": {
			...
		},
		"relationships": {
			...
		}
	},
	"included": [
		{
			"type": "lender-submissions",
			"id": "14",
			"attributes": {
				"other-lender-name": null,
				"active": 1,
				"external-reference": "71d9da25-6480-4097-a5ed-b6dea7ebadc2",
				"external-data": null,
				"created-at": "2022-07-08 08:26:35",
				"updated-at": "2022-07-08 08:26:35"
			},
			"relationships": {
				"application": {
					"data": {
						"type": "applications",
						"id": "14"
					}
				},
				"lender": {
					"data": {
						"type": "lenders",
						"id": "19"
					}
				},
				"validations": {
					"meta": {
						"data-excluded": 1
					},
					"links": {
						"self": "http://nodifi.dat.test/api/v1/lender-submissions/14/relationships/validations",
						"related": "http://nodifi.dat.test/api/v1/lender-submissions/14/validations"
					}
				}
			}
		}
	]
}