<pre>
<code>
{
    "data": {
        "type": "applications",
        "id": "2",
        "attributes": {
            "guid": "46eed33d-4b8f-4f93-957e-1ef9e84bf9e7",
            "clone": 0,
            "meta-data": null,
            "created-at": "2021-10-13 01:54:44",
            "updated-at": "2021-10-13 01:54:44",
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
                "data": []
            },
            "calculation": {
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
                "data": null
            },
            "occupancies": {
                "data": []
            },
            "people": {
                "data": []
            },
            "purchases": {
                "data": []
            },
            "references": {
                "data": []
            },
            "sub": {
                "data": {
                    "type": "subs",
                    "id": "2"
                }
            },
            "creator": {
                "data": {
                    "type": "users",
                    "id": "7"
                }
            },
            "users": {
                "meta": {
                    "data-excluded": 1
                },
                "links": {
                    "self": "http://onlineloans.nodifidb.test/api/v1/applications/2/relationships/users",
                    "related": "http://onlineloans.nodifidb.test/api/v1/applications/2/users"
                }
            },
            "flow-statuses": {
                "data": [
                    {
                        "type": "flow-statuses",
                        "id": "2"
                    },
                    {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                ]
            },
            "step-statuses": {
                "data": [
                    {
                        "type": "step-statuses",
                        "id": "7"
                    },
                    {
                        "type": "step-statuses",
                        "id": "8"
                    },
                    {
                        "type": "step-statuses",
                        "id": "9"
                    },
                    {
                        "type": "step-statuses",
                        "id": "10"
                    },
                    {
                        "type": "step-statuses",
                        "id": "11"
                    },
                    {
                        "type": "step-statuses",
                        "id": "12"
                    },
                    {
                        "type": "step-statuses",
                        "id": "13"
                    },
                    {
                        "type": "step-statuses",
                        "id": "14"
                    },
                    {
                        "type": "step-statuses",
                        "id": "15"
                    },
                    {
                        "type": "step-statuses",
                        "id": "16"
                    },
                    {
                        "type": "step-statuses",
                        "id": "17"
                    },
                    {
                        "type": "step-statuses",
                        "id": "18"
                    }
                ]
            },
            "parts": {
                "data": []
            },
            "validations": {
                "meta": {
                    "data-excluded": 1
                },
                "links": {
                    "self": "http://onlineloans.nodifidb.test/api/v1/applications/2/relationships/validations",
                    "related": "http://onlineloans.nodifidb.test/api/v1/applications/2/validations"
                }
            },
            "quote": {
                "data": null
            },
            "mapping-results": {
                "meta": {
                    "data-excluded": 1
                },
                "links": {
                    "self": "http://onlineloans.nodifidb.test/api/v1/applications/2/relationships/mapping-results",
                    "related": "http://onlineloans.nodifidb.test/api/v1/applications/2/mapping-results"
                }
            },
            "file-notes": {
                "data": []
            }
        }
    },
    "included": [
        {
            "type": "flow-statuses",
            "id": "2",
            "attributes": {
                "current-step": 1,
                "highest-step": null,
                "completed": 0,
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "2"
                    }
                },
                "flow": {
                    "data": {
                        "type": "flows",
                        "id": "71"
                    }
                },
                "step-statuses": {
                    "data": [
                        {
                            "type": "step-statuses",
                            "id": "7"
                        },
                        {
                            "type": "step-statuses",
                            "id": "8"
                        },
                        {
                            "type": "step-statuses",
                            "id": "9"
                        },
                        {
                            "type": "step-statuses",
                            "id": "10"
                        },
                        {
                            "type": "step-statuses",
                            "id": "11"
                        },
                        {
                            "type": "step-statuses",
                            "id": "12"
                        }
                    ]
                }
            }
        },
        {
            "type": "flow-statuses",
            "id": "3",
            "attributes": {
                "current-step": 1,
                "highest-step": null,
                "completed": 0,
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "application": {
                    "data": {
                        "type": "applications",
                        "id": "2"
                    }
                },
                "flow": {
                    "data": {
                        "type": "flows",
                        "id": "71"
                    }
                },
                "step-statuses": {
                    "data": [
                        {
                            "type": "step-statuses",
                            "id": "13"
                        },
                        {
                            "type": "step-statuses",
                            "id": "14"
                        },
                        {
                            "type": "step-statuses",
                            "id": "15"
                        },
                        {
                            "type": "step-statuses",
                            "id": "16"
                        },
                        {
                            "type": "step-statuses",
                            "id": "17"
                        },
                        {
                            "type": "step-statuses",
                            "id": "18"
                        }
                    ]
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "7",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "445"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "8",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "446"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "9",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "447"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "10",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "448"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "11",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "449"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "12",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:11:38",
                "updated-at": "2021-10-13 02:11:38"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "2"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "450"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "13",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "445"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "14",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "446"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "15",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "447"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "16",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "448"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "17",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "449"
                    }
                }
            }
        },
        {
            "type": "step-statuses",
            "id": "18",
            "attributes": {
                "value": "pristine",
                "created-at": "2021-10-13 02:43:48",
                "updated-at": "2021-10-13 02:43:48"
            },
            "relationships": {
                "flow-status": {
                    "data": {
                        "type": "flow-statuses",
                        "id": "3"
                    }
                },
                "step": {
                    "data": {
                        "type": "steps",
                        "id": "450"
                    }
                }
            }
        }
    ]
}
</code>
</pre>