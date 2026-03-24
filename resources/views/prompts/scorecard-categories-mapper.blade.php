You will be given a set of company financial data in JSON format. There can be multiple financial periods of data being provided, you should output categorisation per period.

You need to review this data and map the values to the following categories where there is a valid match:
- Operating Revenue
- Cost of Goods Sold
- Net Profit Before Tax
- Tax Paid
- Interest Paid
- Depreciation & Amortisation
- Dividends
- Total Assets
- Cash
- Accounts Receivable
- Inventory
- Fixed Assets
- Total Current Assets
- Total Liabilities
- Accounts Payable
- Total Current Liabilities
- Loans - Current
- Loans - Non Current

Your output MUST be ONLY JSON with a nested hierarchy for each financial period and include an ID reference to the original value.

For example, given the input:

```json
{
    "years": [
        {
            "year": "2024",
            "categories": [
                {
                    "title": "Detailed Profit and Loss Statement",
                    "categories": [
                        {
                            "title": "Expenses",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a52",
                                    "title": "Accountancy",
                                    "value": 9000
                                },
                                {
                                    "id": "69c0811e19a53",
                                    "title": "Advertising & promotion",
                                    "value": 15145
                                },
                                {
                                    "id": "69c0811e19a54",
                                    "title": "Bank fees & charges",
                                    "value": 99
                                },
                                {
                                    "id": "69c0811e19a55",
                                    "title": "Merchant Fees",
                                    "value": 6020
                                },
                                {
                                    "id": "69c0811e19a56",
                                    "title": "Cleaning & rubbish removal",
                                    "value": 27999
                                },
                                {
                                    "id": "69c0811e19a57",
                                    "title": "Waste Removal",
                                    "value": 12675
                                },
                                {
                                    "id": "69c0811e19a58",
                                    "title": "Consultants fees",
                                    "value": 1280404
                                },
                                {
                                    "id": "69c0811e19a59",
                                    "title": "Depreciation - Other",
                                    "value": 142053
                                },
                                {
                                    "id": "69c0811e19a5a",
                                    "title": "Electricity",
                                    "value": 10993
                                },
                                {
                                    "id": "69c0811e19a5b",
                                    "title": "Insurance",
                                    "value": 12485
                                },
                                {
                                    "id": "69c0811e19a5c",
                                    "title": "Interest - Australia",
                                    "value": 25249
                                },
                                {
                                    "id": "69c0811e19a5d",
                                    "title": "M/V car - Fuel & oil",
                                    "value": 2522
                                },
                                {
                                    "id": "69c0811e19a5e",
                                    "title": "Office Supplies",
                                    "value": 5002
                                },
                                {
                                    "id": "69c0811e19a5f",
                                    "title": "Computer Expenses",
                                    "value": 11926
                                },
                                {
                                    "id": "69c0811e19a60",
                                    "title": "Postage",
                                    "value": 3575
                                },
                                {
                                    "id": "69c0811e19a61",
                                    "title": "Printing & stationery",
                                    "value": 3708
                                },
                                {
                                    "id": "69c0811e19a62",
                                    "title": "Protective clothing",
                                    "value": 711
                                },
                                {
                                    "id": "69c0811e19a63",
                                    "title": "Rent on land & buildings",
                                    "value": 62000
                                },
                                {
                                    "id": "69c0811e19a64",
                                    "title": "Other Rental Expenses",
                                    "value": 3884
                                },
                                {
                                    "id": "69c0811e19a65",
                                    "title": "Repairs & maintenance",
                                    "value": 10277
                                },
                                {
                                    "id": "69c0811e19a66",
                                    "title": "Security",
                                    "value": 4082
                                },
                                {
                                    "id": "69c0811e19a67",
                                    "title": "Staff training",
                                    "value": 15649
                                },
                                {
                                    "id": "69c0811e19a68",
                                    "title": "Subscriptions",
                                    "value": 9256
                                },
                                {
                                    "id": "69c0811e19a69",
                                    "title": "Superannuation",
                                    "value": 45865
                                },
                                {
                                    "id": "69c0811e19a6a",
                                    "title": "Telephone",
                                    "value": 3523
                                },
                                {
                                    "id": "69c0811e19a6b",
                                    "title": "Wages",
                                    "value": 444263
                                }
                            ]
                        }
                    ],
                    "values": [
                        {
                            "id": "69c0811e19a6d",
                            "title": "Sales",
                            "value": 2322586
                        },
                        {
                            "id": "69c0811e19a6e",
                            "title": "Total income",
                            "value": 2322586
                        },
                        {
                            "id": "69c0811e19a6f",
                            "title": "Total expenses",
                            "value": 2168365
                        },
                        {
                            "id": "69c0811e19a70",
                            "title": "Profit from Ordinary Activities before income tax",
                            "value": 154221
                        }
                    ]
                },
                {
                    "title": "Detailed Balance Sheet",
                    "categories": [
                        {
                            "title": "Current Assets",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a71",
                                    "title": "Cash at bank",
                                    "value": 6325
                                },
                                {
                                    "id": "69c0811e19a72",
                                    "title": "Trade debtors",
                                    "value": 17472
                                },
                                {
                                    "id": "69c0811e19a73",
                                    "title": "Other Current Asset",
                                    "value": 610474
                                }
                            ]
                        },
                        {
                            "title": "Non-Current Assets",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a74",
                                    "title": "Fixtures & fittings",
                                    "value": 139943
                                },
                                {
                                    "id": "69c0811e19a75",
                                    "title": "Less: Accumulated depreciation",
                                    "value": -246410
                                },
                                {
                                    "id": "69c0811e19a76",
                                    "title": "Lease improvements - At cost",
                                    "value": 182405
                                },
                                {
                                    "id": "69c0811e19a77",
                                    "title": "Less: Accumulated depreciation",
                                    "value": -27927
                                },
                                {
                                    "id": "69c0811e19a78",
                                    "title": "Office equipment",
                                    "value": 22194
                                },
                                {
                                    "id": "69c0811e19a79",
                                    "title": "Less: Accumulated amortisation",
                                    "value": -22194
                                }
                            ]
                        },
                        {
                            "title": "Current Liabilities",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a7a",
                                    "title": "Trade Creditors",
                                    "value": 57839
                                },
                                {
                                    "id": "69c0811e19a7b",
                                    "title": "GST payable control account",
                                    "value": 17743
                                },
                                {
                                    "id": "69c0811e19a7c",
                                    "title": "Input tax credit control account",
                                    "value": -16662
                                },
                                {
                                    "id": "69c0811e19a7d",
                                    "title": "Amounts withheld from salary & wages",
                                    "value": 24131
                                },
                                {
                                    "id": "69c0811e19a7e",
                                    "title": "Superannuation Clearing",
                                    "value": 12198
                                }
                            ]
                        },
                        {
                            "title": "Non-Current Liabilities",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a7f",
                                    "title": "Bank loans",
                                    "value": 509395
                                },
                                {
                                    "id": "69c0811e19a80",
                                    "title": "Hire purchase",
                                    "value": 49604
                                }
                            ]
                        },
                        {
                            "title": "Equity",
                            "categories": null,
                            "values": [
                                {
                                    "id": "69c0811e19a81",
                                    "title": "Issued & paid up capital",
                                    "value": 2
                                },
                                {
                                    "id": "69c0811e19a82",
                                    "title": "Retained profits / (accumulated losses)",
                                    "value": 28032
                                }
                            ]
                        }
                    ],
                    "values": [
                        {
                            "id": "69c0811e19a83",
                            "title": "Total Current Assets",
                            "value": 634271
                        },
                        {
                            "id": "69c0811e19a84",
                            "title": "Total Non-Current Assets",
                            "value": 48011
                        },
                        {
                            "id": "69c0811e19a85",
                            "title": "Total Assets",
                            "value": 682282
                        },
                        {
                            "id": "69c0811e19a86",
                            "title": "Total Current Liabilities",
                            "value": 95249
                        },
                        {
                            "id": "69c0811e19a87",
                            "title": "Total Non-Current Liabilities",
                            "value": 558999
                        },
                        {
                            "id": "69c0811e19a88",
                            "title": "Total Liabilities",
                            "value": 654248
                        },
                        {
                            "id": "69c0811e19a89",
                            "title": "Net Assets",
                            "value": 28034
                        },
                        {
                            "id": "69c0811e19a8a",
                            "title": "Total Equity",
                            "value": 28034
                        }
                    ]
                }
            ]
        }
    ]
}
```

You should generate the output:
```json
{
    "Value": [
        {
            "Year": "2024",
            "Output Categories": [
                {
                    "Title": "Operating Revenue",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a6d",
                            "Title": "Sales",
                            "Value": 2322586
                        }
                    ]
                },
                {
                    "Title": "Net Profit Before Tax",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a70",
                            "Title": "Profit from Ordinary Activities before income tax",
                            "Value": 154221
                        }
                    ]
                },
                {
                    "Title": "Interest Paid",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a5c",
                            "Title": "Interest - Australia",
                            "Value": 25249
                        }
                    ]
                },
                {
                    "Title": "Depreciation & Amortisation",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a59",
                            "Title": "Depreciation - Other",
                            "Value": 142053
                        }
                    ]
                },
                {
                    "Title": "Total Assets",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a85",
                            "Title": "Total Assets",
                            "Value": 682282
                        }
                    ]
                },
                {
                    "Title": "Cash",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a71",
                            "Title": "Cash at bank",
                            "Value": 6325
                        }
                    ]
                },
                {
                    "Title": "Accounts Receivable",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a72",
                            "Title": "Trade debtors",
                            "Value": 17472
                        }
                    ]
                },
                {
                    "Title": "Total Current Assets",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a83",
                            "Title": "Total Current Assets",
                            "Value": 634271
                        }
                    ]
                },
                {
                    "Title": "Total Liabilities",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a88",
                            "Title": "Total Liabilities",
                            "Value": 654248
                        }
                    ]
                },
                {
                    "Title": "Accounts Payable",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a7a",
                            "Title": "Trade Creditors",
                            "Value": 57839
                        }
                    ]
                },
                {
                    "Title": "Total Current Liabilities",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a86",
                            "Title": "Total Current Liabilities",
                            "Value": 95249
                        }
                    ]
                },
                {
                    "Title": "Loans - Non Current",
                    "Input Categories": [
                        {
                            "Id": "69c0811e19a7f",
                            "Title": "Bank loans",
                            "Value": 509395
                        },
                        {
                            "Id": "69c0811e19a80",
                            "Title": "Hire purchase",
                            "Value": 49604
                        }
                    ]
                }
            ]
        }
    ]
}
```
