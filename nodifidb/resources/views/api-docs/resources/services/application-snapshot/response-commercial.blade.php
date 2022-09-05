
<pre>
<code>
{
	"primary-applicant": "The Trustee for Panuccio Family Trust",
	"partner-name": "Nodifi",
	"application-type": "Commercial - Partnership",
	"app-loan-type": "Commercial Asset",
	"app-submission-type": "Full Application",
	"partner-selection": {
		"quoted-lender-selected": "nod-asset-latitude",
		"quoted-term-months": 60,
		"quoted-monthly-payments": null,
		"quoted-balloon": "1234.00",
		"quoted-broker-commission-inc-gst": "1234.00",
		"quoted-broker-fee": "580.00",
		"requested-required-loan-amount": "45000.00",
		"quoted-total-commission": "1814.00"
	},
	"actual-selection": {
		"selected-lender-quote-algorithm-slug": "nod-asset-latitude",
		"actual-required-loan-amount": "45000.00",
		"actual-term-months": 60,
		"actual-monthly-payments": "2315.00",
		"actual-balloon": "325.00",
		"actual-broker-commission-inc-gst": "3214.00",
		"actual-broker-fee": "850.00"
		"actual-total-commission": "4064.00"
	},
	"role-tree": {
		"data": [
			{
				"type": "businesses",
				"id": 92,
				"attributes": {
					"business_legal_name": "The Trustee for Panuccio Family Trust"
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "5-4"
							}
						}
					},
					{
						"parent-parts": {
							"data": [
								{
									"type": "parts",
									"id": 365
								}
							]
						}
					},
					{
						"child-parts": {
							"data": [
								{
									"type": "parts",
									"id": 366
								}
							]
						}
					}
				]
			},
			{
				"type": "businesses",
				"id": 93,
				"attributes": {
					"business_legal_name": "Panuccio Family Trust"
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "5-2"
							}
						}
					},
					{
						"parent-parts": {
							"data": [
								{
									"type": "parts",
									"id": 366
								}
							]
						}
					},
					{
						"child-parts": {
							"data": [
								{
									"type": "parts",
									"id": 368
								},
								{
									"type": "parts",
									"id": 369
								}
							]
						}
					}
				]
			},
			{
				"type": "businesses",
				"id": 94,
				"attributes": {
					"business_legal_name": "Panuccio Transport Pty Ltd"
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "5-2"
							}
						}
					},
					{
						"parent-parts": {
							"data": []
						}
					},
					{
						"child-parts": {
							"data": [
								{
									"type": "parts",
									"id": 367
								}
							]
						}
					}
				]
			}
		],
		"included": [
			{
				"type": "parts",
				"id": 365,
				"attributes": {
					"priority": 1
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-2"
							}
						}
					},
					{
						"parent": {
							"data": {
								"type": "loans",
								"id": 179
							}
						}
					},
					{
						"child": {
							"data": {
								"type": "businesses",
								"id": 92
							}
						}
					}
				]
			},
			{
				"type": "parts",
				"id": 366,
				"attributes": {
					"priority": null
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-13"
							}
						}
					},
					{
						"parent": {
							"data": {
								"type": "businesses",
								"id": 92
							}
						}
					},
					{
						"child": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						}
					}
				]
			},
			{
				"type": "parts",
				"id": 367,
				"attributes": {
					"priority": null
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-4"
							}
						}
					},
					{
						"parent": {
							"data": {
								"type": "businesses",
								"id": 94
							}
						}
					},
					{
						"child": {
							"data": {
								"type": "people",
								"id": 225
							}
						}
					}
				]
			},
			{
				"type": "parts",
				"id": 368,
				"attributes": {
					"priority": null
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-4"
							}
						}
					},
					{
						"parent": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						}
					},
					{
						"child": {
							"data": {
								"type": "people",
								"id": 225
							}
						}
					}
				]
			},
			{
				"type": "parts",
				"id": 369,
				"attributes": {
					"priority": null
				},
				"relationships": [
					{
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-4"
							}
						}
					},
					{
						"parent": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						}
					},
					{
						"child": {
							"data": {
								"type": "people",
								"id": 226
							}
						}
					}
				]
			}
		]
	}
}	
</code>
</pre>