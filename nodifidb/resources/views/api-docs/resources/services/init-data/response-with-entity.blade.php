<pre>
<code>
{
    "data": [
        {
            "type": "init-flow",
            "output": {
                "application": {
                    "data": {
                        "id": "1",
                        "attributes": {
                            "guid": "ff96b980-ce12-46cf-b74a-a49c477f539a",
                            "group-id": "1",
                            "owner-user-id": "1",
                            "clone": 0,
                            "source-application-id": null,
                            "meta-data": null,
                            "tnf": null,
                            "hybrid-tnf": null,
                            "created-at": "2022-05-05 02:42:53",
                            "updated-at": "2022-05-05 02:42:53",
                            "archived-at": null
                        },
                        "relationships": {
                            "owner": {
                                "data": {
                                    "type": "users",
                                    "id": "1"
                                }
                            },
                            "users": {
                                "data": [
                                    {
                                        "meta": {
                                            "data-excluded": 1
                                        },
                                        "links": {
                                            "self": "http://medezi.nodifidb.test/api/v1/applications/1/relationships/users",
                                            "related": "http://medezi.nodifidb.test/api/v1/applications/1/users"
                                        }
                                    }
                                ]
                            },
                            "loan": {
                                "data": {
                                    "type": "loans",
                                    "id": "1"
                                }
                            },
                            ...........
                            "people": {
                                "data": [
                                    {
                                        "type": "people",
                                        "id": "1"
                                    }
                                ]
                            },
                            ............
                            "group": {
                                "data": {
                                    "type": "groups",
                                    "id": "1"
                                }
                            },
                            "flow-statuses": {
                                "data": [
                                    {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                ]
                            },
                            "step-statuses": {
                                "data": [
                                    {
                                        "type": "step-statuses",
                                        "id": "1"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "2"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "3"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "4"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "5"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "6"
                                    },
                                    {
                                        "type": "step-statuses",
                                        "id": "7"
                                    }
                                ]
                            },
                            "parts": {
                                "data": [
                                    {
                                        "type": "parts",
                                        "id": "1"
                                    }
                                ]
                            },
                            "sub": {
                                "data": {
                                    "type": "sub",
                                    "id": "1"
                                }
                            },
                            ...........
                            },
                            "calculation": {
                                "data": [
                                    {
                                        "type": "calculation",
                                        "id": "1"
                                    }
                                ]
                            },
                            ...........
                        }
                    },
                    "included": [
                        {
                            "type": "users",
                            "id": "1",
                            "attributes": {
                                "created-by-user-id": null,
                                "active": 1,
                                "username": "developer",
                                "email": "developer@nodifi.com.au",
                                "email-verified-at": "2022-03-25 05:48:20",
                                "remember-token": "yes",
                                "created-at": "2022-03-25 05:48:20",
                                "updated-at": "2022-03-25 05:48:20"
                            },
                            "relationships": {
                                "relationships": {
                                    "user-setting": {
                                        "data": {
                                            "type": "user-settings",
                                            "id": 1
                                        }
                                    },
                                    "roles": [
                                        {
                                            "type": "roles",
                                            "id": "5-1"
                                        },
                                        {
                                            "type": "roles",
                                            "id": "1-1"
                                        }
                                    ],
                                    "groups": []
                                }
                            }
                        },
                        {
                            "type": "user-setting",
                            "id": "1",
                            "attributes": {
                                "settingable-id": 1,
                                "settingable-type": "users",
                                "bid": 0,
                                "b2b": 1,
                                "locked-rate": null,
                                "locked-discount": null,
                                "can-submit-app-own": 0,
                                "can-submit-app-others": 0,
                                "can-select-app-owner-own": 0,
                                "can-select-app-owner-others": 0,
                                "attach-to-users-on-applications-created": 0,
                                "attach-to-users-on-applications-updated": 0,
                                "can-select-app-commercial-funding": 0,
                                "can-select-app-commercial-asset": 0,
                                "can-select-app-consumer-personal": 0,
                                "can-select-app-consumer-asset": 0,
                                "can-select-scenario": 0,
                                "can-select-tnf": 0,
                                "can-select-quote": 0,
                                "can-select-application": 0,
                                "created-at": "2022-03-25 05:48:20",
                                "updated-at": "2022-03-25 05:48:20"
                            }
                        },
                        {
                            "type": "loans",
                            "id": "1",
                            "attributes": {
                                "kind-id": "2-5",
                                "loan-type": "Asset Finance",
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
                                "finance-for-business-purposes": "No",
                                "submit-to-lender": null,
                                "lender-plenti-customer-reason": null,
                                "lender-plenti-customer-reason-explanation": null,
                                "lender-plenti-customer-paid-method-when-loan-due": null
                            },
                            "relationships": [
                                {
                                    "application": {
                                        "data": {
                                            "type": "applications",
                                            "id": 1
                                        }
                                    }
                                },
                                {
                                    "kind": {
                                        "data": {
                                            "type": "kinds",
                                            "id": "2-5"
                                        }
                                    }
                                },
                                {
                                    "childParts": {
                                        "data": [
                                            {
                                                "type": "parts",
                                                "id": 1
                                            }
                                        ]
                                    }
                                }
                            ]
                        },
                        {
                            "type": "calculations",
                            "id": "1",
                            "attributes": {
                                "application-type": "Consumer - Individual",
                                "loan-amount": null,
                                "primary-applicant-id": 1,
                                "primary-applicant-type": "people"
                            }
                        },
                        {
                            "type": "flow-statuses",
                            "id": "1",
                            "attributes": {
                                "current-step": 1,
                                "highest-step": null,
                                "completed": 0
                            },
                            "relationships": {
                                "flow": {
                                    "data": {
                                        "type": "flow",
                                        "id": "1"
                                    }
                                },
                                "entity": {
                                    "data": {
                                        "type": "people",
                                        "id": "1"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "1",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "1"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "2",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "2"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "3",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "3"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "4",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "4"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "5",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "5"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "6",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "6"
                                    }
                                }
                            }
                        },
                        {
                            "type": "step-statuses",
                            "id": "7",
                            "attributes": {
                                "value": "pristine",
                                "included": 1,
                                "enabled": 1,
                                "laravel-through-key": 1
                            },
                            "relationships": {
                                "flow-status": {
                                    "data": {
                                        "type": "flow-statuses",
                                        "id": "1"
                                    }
                                },
                                "step": {
                                    "data": {
                                        "type": "steps",
                                        "id": "7"
                                    }
                                }
                            }
                        }
                    ]
                },
                "flow": {
                    "data": {
                        "type": "flows",
                        "id": "1",
                        "attributes": {
                            "slug": "b2b-consumer-asset",
                            "description": "B2B full application for consumer asset loans.",
                            "parent-flow-id": null,
                            "controller": null,
                            "created-at": "2022-03-25 05:48:25",
                            "updated-at": "2022-03-29 09:32:34",
                            "config": "{\"flow\":{\"redirect\":{\"on-complete-flow\":\"completed-flows\\/b2b\\/on-complete\\/{flow}\\/{application}\",\"on-request-completed-flow\":\"completed-flows\\/b2b\\/completed\\/{flow}\\/{application}\"},\"steps\":[{\"id\":15,\"name\":\"Loan Requirements\",\"css-class\":null,\"icon\":\"mdi-file-document-edit-outline\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":59,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":60,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":61,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":62,\"component\":{\"name\":\"AssetLoanEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":63,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":64,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":16,\"name\":\"Applicants\",\"css-class\":null,\"icon\":\"mdi-account-group\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":65,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":66,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":67,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":68,\"component\":{\"name\":\"ApplicantEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":69,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":70,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":17,\"name\":\"Address History\",\"css-class\":null,\"icon\":\"mdi-map-marker\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":71,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":72,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":73,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":74,\"component\":{\"name\":\"ResidentialHistoryEditor2\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":75,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":76,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":18,\"name\":\"Financial Objects\",\"css-class\":null,\"icon\":\"mdi-widgets\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":77,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":78,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":79,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":80,\"component\":{\"name\":\"FinancialObjectsEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":81,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":82,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":19,\"name\":\"References\",\"css-class\":null,\"icon\":\"mdi-account-check\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":83,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":84,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":85,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":86,\"component\":{\"name\":\"ReferenceEditor1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":87,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":88,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]}},{\"id\":20,\"name\":\"Indicative Quote\",\"css-class\":null,\"icon\":\"mdi-comment-quote-outline\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":89,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":90,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":91,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":92,\"component\":{\"name\":\"QuoteTool1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":93,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]},\"states\":{\"enabled\":{\"methods\":[{\"side\":\"client\",\"name\":\"allPreviousStepsAreValid\",\"arguments\":null}]}}},{\"id\":21,\"name\":\"Submit\",\"css-class\":null,\"icon\":\"mdi-check-decagram\",\"can-bypass\":1,\"layout\":{\"name\":\"LeftSideBar1\",\"spaces\":[{\"name\":\"Header\",\"blocks\":[{\"id\":94,\"component\":{\"name\":\"Header1\"},\"subscriptions\":[],\"settings\":[{\"name\":\"showLeftSideBarToggleButton\",\"value\":\"1\",\"context\":\"component\"}]}]},{\"name\":\"Footer\",\"blocks\":[{\"id\":95,\"component\":{\"name\":\"Footer1\"},\"subscriptions\":[],\"settings\":[]}]},{\"name\":\"Page\",\"blocks\":[{\"id\":96,\"component\":{\"name\":\"StepHeader1\"},\"subscriptions\":[],\"settings\":[]},{\"id\":97,\"component\":{\"name\":\"AppSubmitter1\"},\"subscriptions\":[\"Stepable\"],\"settings\":[]},{\"id\":98,\"component\":{\"name\":\"StepIncrementer1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]},{\"name\":\"LeftSideBar\",\"blocks\":[{\"id\":99,\"component\":{\"name\":\"StepSelector1\"},\"subscriptions\":[\"Navable\"],\"settings\":[]}]}]},\"states\":{\"enabled\":{\"methods\":[{\"side\":\"client\",\"name\":\"allPreviousStepsAreValid\",\"arguments\":null}]}}}]}}"
                        }
                    }
                },
                "term-group": null
            }
        }
    ]
}
</code>
</pre>