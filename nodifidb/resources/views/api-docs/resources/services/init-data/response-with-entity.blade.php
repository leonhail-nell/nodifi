<pre>
<code>
{
    "data": [
        {
            "type": "init-flow",
            "output": {
                "application": {
                    "data": {
                        "id": 1,
                        "attributes": {
                            "guid": "bdfa42bf-6b96-46bd-9339-cc4b81a26537",
                            "group_id": 1,
                            "owner_user_id": 1,
                            "clone": 0,
                            "source_application_id": null,
                            "meta_data": null,
                            "tnf": null,
                            "hybrid_tnf": null,
                            "created_at": "2022-02-24 02:02:38",
                            "updated_at": "2022-02-24 02:02:38",
                            "archived_at": null
                        },
                        "relationships": {
                            "owner": {
                                "data": [
                                    {
                                        "type": "users",
                                        "id": 1
                                    }
                                ]
                            },
                            "users": {
                                "data": [
                                    {
                                        "meta": {
                                            "data-excluded": 1
                                        },
                                        "links": {
                                            "self": "http://nodifi.nodifidb.test/api/v1/applications/18/relationships/users",
                                            "related": "http://nodifi.nodifidb.test/api/v1/applications/18/users"
                                        }
                                    }
                                ]
                            },
                            "loan": {
                                "data": [
                                    {
                                        "type": "loans",
                                        "id": 1
                                    }
                                ]
                            },
                            "box": {
                                "data": []
                            },
                            "purchases": {
                                "data": []
                            },
                            "addresses": {
                                "data": []
                            },
                            "occupancies": {
                                "data": []
                            },
                            "people": {
                                "data": [
                                    {
                                        "type": "people",
                                        "id": 1
                                    }
                                ]
                            },
                            "businesses": {
                                "data": []
                            },
                            "references": {
                                "data": []
                            },
                            "assets": {
                                "data": []
                            },
                            "liabilities": {
                                "data": []
                            },
                            "incomes": {
                                "data": []
                            },
                            "expenses": {
                                "data": []
                            },
                            "validations": {
                                "data": [
                                    {
                                        "meta": {
                                            "data-excluded": 1
                                        },
                                        "links": {
                                            "self": "http://nodifi.nodifidb.test/api/v1/applications/18/relationships/validations",
                                            "related": "http://nodifi.nodifidb.test/api/v1/applications/18/validations"
                                        }
                                    }
                                ]
                            },
                            "group": {
                                "data": [
                                    {
                                        "type": "groups",
                                        "id": 1
                                    }
                                ]
                            },
                            "flow-statuses": {
                                "data": [
                                    {
                                        "type": "flow-statuses",
                                        "id": 1
                                    }
                                ]
                            },
                            "step-statuses": {
                                "data": [
                                    {
                                        "type": "step-statuses",
                                        "id": 1
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 2
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 3
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 4
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 5
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 6
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 7
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": 8
                                    }
                                ]
                            },
                            "parts": {
                                "data": [
                                    {
                                        "type": "parts",
                                        "id": 1
                                    }
                                ]
                            },
                            "sub": {
                                "data": [
                                    {
                                        "type": "sub",
                                        "id": 1
                                    }
                                ]
                            },
                            "bid": {
                                "data": []
                            },
                            "bid-lenders": {
                                "data": []
                            },
                            "leads": {
                                "data": []
                            },
                            "calculation": {
                                "data": [
                                    {
                                        "type": "calculation",
                                        "id": 1
                                    }
                                ]
                            },
                            "quote": {
                                "data": []
                            },
                            "mapping-results": {
                                "data": [
                                    {
                                        "meta": {
                                            "data-excluded": 1
                                        },
                                        "links": {
                                            "self": "http://nodifi.nodifidb.test/api/v1/applications/18/relationships/mapping-results",
                                            "related": "http://nodifi.nodifidb.test/api/v1/applications/18/mapping-results"
                                        }
                                    }
                                ]
                            },
                            "file-notes": {
                                "data": []
                            },
                            "event-logs": {
                                "data": [
                                    {
                                        "meta": {
                                            "data-excluded": 1
                                        },
                                        "links": {
                                            "self": "http://nodifi.nodifidb.test/api/v1/applications/18/relationships/event-logs",
                                            "related": "http://nodifi.nodifidb.test/api/v1/applications/18/event-logs"
                                        }
                                    }
                                ]
                            },
                            "commitments": {
                                "data": []
                            },
                            "lender-subs": {
                                "data": []
                            }
                        }
                    },
                    "included": {
                        "loan": {
                            "id": 1,
                            "attributes": {
                                "kind_id": "2-5",
                                "loan_type": "Asset Finance",
                                "lead_purpose": null,
                                "lead_loan_amount": null,
                                "client_ideal_repayment": null,
                                "requested_payment_frequency": null,
                                "budgeted_payment_amount": null,
                                "quoted_lender_selected": "Plenti",
                                "quoted_term_months": null,
                                "quoted_monthly_payments": null,
                                "quoted_payment_terms": null,
                                "quoted_naf": null,
                                "quoted_balloon": null,
                                "quoted_base_rate": null,
                                "quoted_customer_rate": null,
                                "quoted_broker_commission_inc_gst": null,
                                "quoted_bank_fees": null,
                                "quoted_broker_fee": null,
                                "quoted_account_fee": null,
                                "submission_comments": null,
                                "sale_type": null,
                                "sum_purchase_price": null,
                                "bank_bsb_number": null,
                                "bank_account_name": null,
                                "bank_account_number": null,
                                "personal_loan_reason": null,
                                "requested_broker_fee": null,
                                "requested_writing_rate": null,
                                "customer_discount_rate": null,
                                "quoted_results": null,
                                "finance_for_business_purposes": "No",
                                "submit_to_lender": null,
                                "lender_plenti_customer_reason": null,
                                "lender_plenti_customer_reason_explanation": null,
                                "lender_plenti_customer_paid_method_when_loan_due": null
                            }
                        },
                        "calculation": {
                            "id": 1,
                            "attributes": {
                                "application_type": "Consumer - Individual",
                                "loan_amount": null,
                                "primary_applicant_id": 9,
                                "primary_applicant_type": "people"
                            }
                        },
                        "flow-statuses": [
                            {
                                "id": 1,
                                "attributes": {
                                    "flow_id": 1,
                                    "current_step": 1,
                                    "highest_step": null,
                                    "completed": 0
                                }
                            }
                        ],
                        "step-statuses": [
                            {
                                "id": 1,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 1,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 2,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 2,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 3,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 3,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 4,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 4,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 5,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 5,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 6,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 6,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 7,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 7,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            },
                            {
                                "id": 8,
                                "attributes": {
                                    "flow_status_id": 1,
                                    "step_id": 8,
                                    "value": "pristine",
                                    "included": 1,
                                    "enabled": 1,
                                    "laravel_through_key": 18
                                }
                            }
                        ],
                        "box": {
                            "folder-status": "new",
                            "data": []
                        }
                    }
                },
                "flow": {
                    "flow-slug": "b2b-consumer-asset",
                    "config": "{\"flow\":{\"redirect\":{\"on-complete-flow\":null,\"on-request-completed-flow\":null},\"steps\":[{\"id\":15,\"name\":\"Loan Requirements\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":59,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":60,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":61,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":62,\"component\":{\"name\":\"AssetLoanEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":63,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":64,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":16,\"name\":\"Applicants\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":65,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":66,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":67,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":68,\"component\":{\"name\":\"ApplicantEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":69,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":70,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":17,\"name\":\"Address History\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":71,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":72,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":73,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":74,\"component\":{\"name\":\"ResidentialHistoryEditor2\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":75,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":76,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":18,\"name\":\"Financial Objects\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":77,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":78,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":79,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":80,\"component\":{\"name\":\"FinancialObjectsEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":81,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":82,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":19,\"name\":\"References\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":83,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":84,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":85,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":86,\"component\":{\"name\":\"ReferenceEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":87,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":88,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":20,\"name\":\"Direct Debit\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":89,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":90,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":91,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":92,\"component\":{\"name\":\"DirectDebitEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":93,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":94,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":21,\"name\":\"Indicative Quote\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":95,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":96,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":97,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":98,\"component\":{\"name\":\"QuoteTool1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":99,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":22,\"name\":\"Submit\",\"css-class\":null,\"icon\":null,\"can-bypass\":null,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":100,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":101,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":102,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":103,\"component\":{\"name\":\"CallToAction1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":104,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":105,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}}]}}"
                },
                "term-group": "plenti-asset-submission"
            }
        }
    ]
}
</code>
</pre>