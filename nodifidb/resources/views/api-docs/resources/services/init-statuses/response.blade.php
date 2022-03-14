<pre>
<code>
{
    "data": {
        "type": "applications",
        "id": "1",
        "attributes": {
            "guid": "291c7b91-9c5c-41f7-8700-39741ecbf94b",
            "clone": 0,
            "meta-data": null,
            "tnf": null,
            "hybrid-tnf": null,
            "created-at": "2021-10-15 00:58:26",
            "updated-at": "2021-10-15 00:58:26",
            "archived-at": null
        },
        "relationships": {
            ...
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
                    }
                ]
            },
            ...
        }
    },
    "included": [
        {
            "type": "flow-statuses",
            "id": "1",
            "attributes": {
                "entity-type": "people",
                "current-step": 1,
                "highest-step": null,
                "completed": 0,
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "1"
                    }
                },
                "entity": {
                    "data": [
                        {
                            "type": "people",
                            "id": "1"
                        }
                    ]
                },
                "flow": {
                    "data": {
                        "type": "flows",
                        "id": "1"
                    }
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
                        }
                    ]
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "1",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
                "created-at": "2021-10-15 00:59:33",
                "updated-at": "2021-10-15 00:59:33"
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
        }
    ]
}
</code>
</pre>