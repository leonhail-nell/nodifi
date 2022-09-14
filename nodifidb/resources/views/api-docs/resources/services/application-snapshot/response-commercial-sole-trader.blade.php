
<pre>
<code>
{
	"data": {
		"primary-applicant": "Commercial App - Sole Trader Test",
		"partner-name": "Nodifi",
		"application-type": "Commercial - Sole Trader",
		"app-loan-type": "Commercial Asset",
		"app-submission-type": "Full Application",
		"partner-selection": {
			"quoted-lender-selected": "nod-asset-latitude",
			"quoted-term-months": 60,
			"quoted-monthly-payments": "2562.19",
			"quoted-balloon": "30000.00",
			"quoted-broker-commission-inc-gst": "4224.00",
			"quoted-broker-fee": null,
			"requested-required-loan-amount": "64000.00",
			"quoted-total-commission": "4224.00"
		},
		"actual-selection": {
			"selected-lender-quote-algorithm-slug": "nod-asset-latitude",
			"actual-required-loan-amount": "64000.00",
			"actual-term-months": 60,
			"actual-monthly-payments": "4321.00",
			"actual-balloon": "10000.00",
			"actual-broker-commission-inc-gst": "1234.00",
			"actual-broker-fee": "995.00",
			"actual-total-commission": "2229.00"
		},
		"role-tree": {
			"data": {
				"type": "applications",
				"id": 15,
				"attributes": {
					"guid": "27cb62df-ac82-4f81-b25f-127840f060ff"
				},
				"relationships": {
					"businesses": {
						"data": []
					},
					"loan": {
						"data": {
							"type": "loans",
							"id": 10
						}
					},
					"people": {
						"data": [
							{
								"type": "people",
								"id": 11
							}
						]
					}
				}
			},
			"included": [
				{
					"type": "people",
					"id": 11,
					"attributes": {
						"first-name": "Commercial App - Sole Trader",
						"last-name": "Test"
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "4-2"
							}
						},
						"parent-parts": {
							"data": [
								{
									"type": "parts",
									"id": 28
								}
							]
						}
					}
				},
				{
					"type": "parts",
					"id": 28,
					"attributes": {
						"priority": 1
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-2"
							}
						},
						"parent": {
							"data": {
								"type": "loans",
								"id": 10
							}
						},
						"child": {
							"data": {
								"type": "people",
								"id": 11
							}
						}
					}
				}
			]
		}
	}
}
</code>
</pre>