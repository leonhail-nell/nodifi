
<pre>
<code>
{
	"data": {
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
			"actual-broker-fee": "850.00",
			"actual-total-commission": "4064.00"
		},
		"role-tree": {
			"data": {
				"type": "applications",
				"id": 207,
				"attributes": {
					"guid": "0cc58c1f-e1cf-4e9a-9b36-70add0ac2f4a"
				},
				"relationships": {
					"businesses": {
						"data": [
							{
								"type": "businesses",
								"id": 92
							},
							{
								"type": "businesses",
								"id": 93
							}
						]
					},
					"loan": {
						"data": {
							"type": "loans",
							"id": 179
						}
					},
					"people": {
						"data": [
							{
								"type": "people",
								"id": 225
							},
							{
								"type": "people",
								"id": 226
							}
						]
					}
				}
			},
			"included": [
				{
					"type": "businesses",
					"id": 92,
					"attributes": {
						"business_legal_name": "The Trustee for Panuccio Family Trust"
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "5-4"
							}
						},
						"parent-parts": {
							"data": [
								{
									"type": "parts",
									"id": 365
								}
							]
						},
						"child-parts": {
							"data": [
								{
									"type": "parts",
									"id": 366
								}
							]
						}
					}
				},
				{
					"type": "businesses",
					"id": 93,
					"attributes": {
						"business_legal_name": "Panuccio Family Trust"
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "5-2"
							}
						},
						"parent-parts": {
							"data": [
								{
									"type": "parts",
									"id": 366
								}
							]
						},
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
				},
				{
					"type": "people",
					"id": 225,
					"attributes": {
						"first_name": "Joseph",
						"last_name": "Panuccio"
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
									"id": 368
								}
							]
						}
					}
				},
				{
					"type": "people",
					"id": 226,
					"attributes": {
						"first_name": "Another Director",
						"last_name": "PGATest"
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
									"id": 369
								}
							]
						}
					}
				},
				{
					"type": "parts",
					"id": 365,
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
								"id": 179
							}
						},
						"child": {
							"data": {
								"type": "businesses",
								"id": 92
							}
						}
					}
				},
				{
					"type": "parts",
					"id": 366,
					"attributes": {
						"priority": null
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-13"
							}
						},
						"parent": {
							"data": {
								"type": "businesses",
								"id": 92
							}
						},
						"child": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						}
					}
				},
				{
					"type": "parts",
					"id": 368,
					"attributes": {
						"priority": null
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-4"
							}
						},
						"parent": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						},
						"child": {
							"data": {
								"type": "people",
								"id": 225
							}
						}
					}
				},
				{
					"type": "parts",
					"id": 369,
					"attributes": {
						"priority": null
					},
					"relationships": {
						"kind": {
							"data": {
								"type": "kinds",
								"id": "3-4"
							}
						},
						"parent": {
							"data": {
								"type": "businesses",
								"id": 93
							}
						},
						"child": {
							"data": {
								"type": "people",
								"id": 226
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