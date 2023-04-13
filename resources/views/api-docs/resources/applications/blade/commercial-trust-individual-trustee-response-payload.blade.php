<pre>
<code>
{
    "data": {
        "type": "applications",
        "id": "1",
        "attributes": {
            "guid": "[auto_generated]",
            "status": "[auto_generated]",
            "stage": "[auto_generated]",
            "created-at": "[auto_generated]",
            "updated-at": "[auto_generated]"
            "archived-at": null
        },
        "relationships": {
            "addresses": {
                "data": []
            },
            "assets": {
                "data": []
            },
            "bid": {
                "data": null
            },
            "bid-lenders": {
                "data": []
            },
            "box": {
                "data": null
            },
            "businesses": {
                "data": [
                    {
                        "type": "businesses",
                        "id": "1"
                    }
                ]
            },
            "calculation": {
                "data": null
            },
            "event-logs": {
                "data": null
            },
            "expenses": {
                "data": []
            },
            "group": {
                "data": {
                    "type": "groups",
                    "id": "1"
                }
            },
            "incomes": {
                "data": []
            },
            "leads": {
                "data": []
            },
            "liabilities": {
                "data": []
            },
            "loan": {
                "data": {
                    "type": "loans",
                    "id": "1"
                }
            },
            "occupancies": {
                "data": []
            },
            "people": {
                "data": [
                    {
                        "type": "people",
                        "id": "1"
                    }
                ]
            },
            "purchases": {
                "data": []
            },
            "references": {
                "data": []
            },
            "sub": {
                "data": null
            },
            "owner": {
                "data": {
                    "type": "users",
                    "id": "1"
                }
            },
            "users": {
                "data": [
                    {
                        "type": "users",
                        "id": "1"
                    }
                ]
            },
            "flow-statuses": {
                "data": []
            },
            "step-statuses": {
                "data": []
            },
            "parts": {
                "data": [
                    {
                        "type": "parts",
                        "id": "1"
                    },
                    {
                        "type": "parts",
                        "id": "2"
                    }
                ]
            },
            "validations": {
                "data": []
            },
            "quote": {
                "data": null
            }
        }
    },
    "included": [
        {
            "type": "businesses",
            "id": "1",
            "attributes": {
                "business-legal-name": null,
                "abn-number": null,
                "acn-number": null,
                "business-phone-number": null,
                "registered-business-name": null,
                "nature-of-business": null,
                "date-registered-abn": null,
                "date-registered-gst": null,
                "gst-registered": null,
                "deposit-available": null,
                "last-tax-return-available": null,
                "cash-flow-forecast-available": null,
                "created-at": "[auto_generated]",
                "updated-at": "[auto_generated]"
            },
            "relationships": {
                "addresses": {
                    "data": []
                },
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "assets": {
                    "data": []
                },
                "expenses": {
                    "data": []
                },
                "incomes": {
                    "data": []
                },
                "liabilities": {
                    "data": []
                },
                "parent-parts": {
                    "data": [
                        {
                            "type": "parts",
                            "id": "1"
                        }
                    ]
                },
                "child-parts": {
                    "data": [
                        {
                            "type": "parts",
                            "id": "2"
                        }
                    ]
                },
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "5-4"
                    }
                },
                "validations": {
                    "data": []
                }
            }
        },
        {
            "type": "loans",
            "id": "1",
            "attributes": {
                "loan-type": null,
                "finance-for-business-purposes": "Yes",
                "lead-purpose": null,
                "lead-loan-amount": null,
                "client-ideal-repayment": null,
                "requested-payment-frequency": null,
                "budgeted-payment-amount": null,
                "quoted-lender-selected": null,
                "quoted-term-months": null,
                "quoted-monthly-payments": null,
                "quoted-payment-terms": null,
                "quoted-naf": null,
                "quoted-balloon": null,
                "quoted-base-rate": null,
                "quoted-customer-rate": null,
                "quoted-broker-commission-inc-gst": null,
                "quoted-bank-fees": null,
                "quoted-broker-fee": null,
                "quoted-account-fee": null,
                "submission-comments": null,
                "sale-type": null,
                "sum-purchase-price": null,
                "bank-bsb-number": null,
                "bank-account-name": null,
                "bank-account-number": null,
                "personal-loan-reason": null,
                "requested-broker-fee": null,
                "requested-writing-rate": null,
                "customer-discount-rate": null,
                "quoted-results": null,
                "created-at": "[auto_generated]",
                "updated-at": "[auto_generated]"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "child-parts": {
                    "data": [
                        {
                            "type": "parts",
                            "id": "1"
                        }
                    ]
                },
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "2-4"
                    }
                },
                "validations": {
                    "data": []
                }
            }
        },
        {
            "type": "people",
            "id": "1",
            "attributes": {
                "first-name": null,
                "middle-name": null,
                "last-name": null,
                "date-of-birth": null,
                "marital-status": null,
                "number-of-dependants": null,
                "age-of-dependants": null,
                "mobile-phone": null,
                "other-phone": null,
                "email": null,
                "primary-country-of-citizenship": null,
                "secondary-country-of-citizenship": null,
                "visa-expiry-date": null,
                "previous-bankrupt": null,
                "bankruptcy-status": null,
                "bankruptcy-declared-date": null,
                "bankruptcy-discharge-date": null,
                "medicare-number": null,
                "drivers-licence-number": null,
                "drivers-licence-state": null,
                "drivers-licence-card-number": null,
                "drivers-licence-expiry": null,
                "passport-number": null,
                "passport-expiry": null,
                "gender": null,
                "credit-status": null,
                "comprehensive-credit-score": null,
                "visa": null,
                "created-at": "[auto_generated]",
                "updated-at": "[auto_generated]"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "incomes": {
                    "data": []
                },
                "assets": {
                    "data": []
                },
                "liabilities": {
                    "data": []
                },
                "expenses": {
                    "data": []
                },
                "occupancies": {
                    "data": []
                },
                "parent-parts": {
                    "data": [
                        {
                            "type": "parts",
                            "id": "2"
                        }
                    ]
                },
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "4-2"
                    }
                },
                "validations": {
                    "data": []
                }
            }
        },
        {
            "type": "parts",
            "id": "1",
            "attributes": {
                "priority": 1
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "3-2"
                    }
                },
                "parent": {
                    "data": {
                        "type": "loans",
                        "id": "1"
                    }
                },
                "child": {
                    "data": {
                        "type": "businesses",
                        "id": "1"
                    }
                },
                "validations": {
                    "data": []
                }
            }
        },
        {
            "type": "parts",
            "id": "2",
            "attributes": {
                "priority": 1
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "kind": {
                    "data": {
                        "type": "kinds",
                        "id": "3-13"
                    }
                },
                "parent": {
                    "data": {
                        "type": "businesses",
                        "id": "1"
                    }
                },
                "child": {
                    "data": {
                        "type": "people",
                        "id": "1"
                    }
                },
                "validations": {
                    "data": []
                }
            }
        }
    ]
}
</code>
</pre>