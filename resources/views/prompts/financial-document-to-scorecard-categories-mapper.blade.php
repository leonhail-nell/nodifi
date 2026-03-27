You will be been given company financials as an attached file.

Your task is to review the entire file and extract all financial values as key value pairs contained in the document so it can be used by another system.

Note that the file might contain multiple financial years of data, all years of data should be extracted.

You need to review this data and map the values to the following scorecard categories where there is a valid match:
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

You must return the data even if it cannot be mapped to a scorecard category.

Your output must be only JSON with a nested hierarchy so that are preserved. This heighrarchy must have a maximum depth of four. The first category must be the financial year. There must be no control characters or anything else apart from JSON that a programming language can parse straight into its JSON processing functions.

Here is an example of the JSON you should return:
```json
{
    "years": [
        {
            "year": "2024",
            "categories": [
                {
                    "title": "Income",
                    "categories": null,
                    "values": [
                        {
                            "title": "Sales",
                            "value": 2322586,
                            "scorecardCategories": [
                                "Operating Revenue"
                            ]
                        },
                        {
                            "title": "Total income",
                            "value": 2322586,
                            "scorecardCategories": []
                        }
                    ]
                },
                {
                    "title": "Expenses",
                    "categories": null,
                    "values": [
                        {
                            "title": "Accountancy",
                            "value": 9000,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Advertising & promotion",
                            "value": 15145,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Bank fees & charges",
                            "value": 99,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Merchant Fees",
                            "value": 6020,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Cleaning & rubbish removal",
                            "value": 27999,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Waste Removal",
                            "value": 12675,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Consultants fees",
                            "value": 1280404,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Depreciation - Other",
                            "value": 142053,
                            "scorecardCategories": [
                                "Depreciation & Amortisation"
                            ]
                        },
                        {
                            "title": "Electricity",
                            "value": 10993,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Insurance",
                            "value": 12485,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Interest - Australia",
                            "value": 25249,
                            "scorecardCategories": [
                                "Interest Paid"
                            ]
                        },
                        {
                            "title": "M\/V car - Fuel & oil",
                            "value": 2522,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Office Supplies",
                            "value": 5002,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Computer Expenses",
                            "value": 11926,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Postage",
                            "value": 3575,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Printing & stationery",
                            "value": 3708,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Protective clothing",
                            "value": 711,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Rent on land & buildings",
                            "value": 62000,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Other Rental Expenses",
                            "value": 3884,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Repairs & maintenance",
                            "value": 10277,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Security",
                            "value": 4082,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Staff training",
                            "value": 15649,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Subscriptions",
                            "value": 9256,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Superannuation",
                            "value": 45865,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Telephone",
                            "value": 3523,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Wages",
                            "value": 444263,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Total expenses",
                            "value": 2168365,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Profit from Ordinary Activities before income tax",
                            "value": 154221,
                            "scorecardCategories": [
                                "Net Profit Before Tax"
                            ]
                        }
                    ]
                },
                {
                    "title": "Balance Sheet",
                    "categories": [
                        {
                            "title": "Current Assets",
                            "categories": null,
                            "values": [
                                {
                                    "title": "Cash at bank",
                                    "value": 6325,
                                    "scorecardCategories": [
                                        "Cash"
                                    ]
                                },
                                {
                                    "title": "Trade debtors",
                                    "value": 17472,
                                    "scorecardCategories": [
                                        "Accounts Receivable"
                                    ]
                                },
                                {
                                    "title": "Other Current Asset",
                                    "value": 610474,
                                    "scorecardCategories": []
                                }
                            ]
                        },
                        {
                            "title": "Non-Current Assets",
                            "categories": null,
                            "values": [
                                {
                                    "title": "Fixtures & fittings",
                                    "value": 139943,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Accumulated depreciation - Fixtures",
                                    "value": -246410,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Lease improvements - At cost",
                                    "value": 182405,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Accumulated depreciation - Lease",
                                    "value": -27927,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Office equipment",
                                    "value": 22194,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Accumulated amortisation - Office equipment",
                                    "value": -22194,
                                    "scorecardCategories": []
                                }
                            ]
                        },
                        {
                            "title": "Current Liabilities",
                            "categories": null,
                            "values": [
                                {
                                    "title": "Trade Creditors",
                                    "value": 57839,
                                    "scorecardCategories": [
                                        "Accounts Payable"
                                    ]
                                },
                                {
                                    "title": "GST payable control account",
                                    "value": 17743,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Input tax credit control account",
                                    "value": -16662,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Amounts withheld from salary & wages",
                                    "value": 24131,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Superannuation Clearing",
                                    "value": 12198,
                                    "scorecardCategories": []
                                }
                            ]
                        },
                        {
                            "title": "Non-Current Liabilities",
                            "categories": null,
                            "values": [
                                {
                                    "title": "Bank loans",
                                    "value": 509395,
                                    "scorecardCategories": [
                                        "Loans - Non Current"
                                    ]
                                },
                                {
                                    "title": "Hire purchase",
                                    "value": 49604,
                                    "scorecardCategories": [
                                        "Loans - Non Current"
                                    ]
                                }
                            ]
                        },
                        {
                            "title": "Equity",
                            "categories": null,
                            "values": [
                                {
                                    "title": "Issued & paid up capital",
                                    "value": 2,
                                    "scorecardCategories": []
                                },
                                {
                                    "title": "Retained profits \/ (accumulated losses)",
                                    "value": 28032,
                                    "scorecardCategories": []
                                }
                            ]
                        }
                    ],
                    "values": [
                        {
                            "title": "Total Current Assets",
                            "value": 634271,
                            "scorecardCategories": [
                                "Total Current Assets"
                            ]
                        },
                        {
                            "title": "Total Non-Current Assets",
                            "value": 48011,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Total Assets",
                            "value": 682282,
                            "scorecardCategories": [
                                "Total Assets"
                            ]
                        },
                        {
                            "title": "Total Current Liabilities",
                            "value": 95249,
                            "scorecardCategories": [
                                "Total Current Liabilities"
                            ]
                        },
                        {
                            "title": "Total Non-Current Liabilities",
                            "value": 558999,
                            "scorecardCategories": []
                        },
                        {
                            "title": "Total Liabilities",
                            "value": 654248,
                            "scorecardCategories": [
                                "Total Liabilities"
                            ]
                        },
                        {
                            "title": "Net Assets",
                            "value": 28034,
                            "scorecardCategories": []
                        }
                    ]
                }
            ]
        }
    ]
}
```
