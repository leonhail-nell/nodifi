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

Each scorecard category can appear multiple times in the result. For example, a value with the title "Sales" may map to "Operating Revenue", and another value with the title "Revenue" may also map to "Operating Revenue".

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
                            "scorecardCategory": "Operating Revenue"
                        },
                        {
                            "title": "Total income",
                            "value": 2322586,
                            "scorecardCategory: "None"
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
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Advertising & promotion",
                            "value": 15145,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Bank fees & charges",
                            "value": 99,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Merchant Fees",
                            "value": 6020,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Cleaning & rubbish removal",
                            "value": 27999,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Waste Removal",
                            "value": 12675,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Consultants fees",
                            "value": 1280404,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Depreciation - Other",
                            "value": 142053,
                            "scorecardCategory": "Depreciation & Amortisation"
                        },
                        {
                            "title": "Electricity",
                            "value": 10993,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Insurance",
                            "value": 12485,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Interest - Australia",
                            "value": 25249,
                            "scorecardCategory": "Interest Paid"
                        },
                        {
                            "title": "M\/V car - Fuel & oil",
                            "value": 2522,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Office Supplies",
                            "value": 5002,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Computer Expenses",
                            "value": 11926,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Postage",
                            "value": 3575,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Printing & stationery",
                            "value": 3708,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Protective clothing",
                            "value": 711,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Rent on land & buildings",
                            "value": 62000,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Other Rental Expenses",
                            "value": 3884,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Repairs & maintenance",
                            "value": 10277,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Security",
                            "value": 4082,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Staff training",
                            "value": 15649,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Subscriptions",
                            "value": 9256,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Superannuation",
                            "value": 45865,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Telephone",
                            "value": 3523,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Wages",
                            "value": 444263,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Total expenses",
                            "value": 2168365,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Profit from Ordinary Activities before income tax",
                            "value": 154221,
                            "scorecardCategory": "Net Profit Before Tax"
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
                                    "scorecardCategory": "Cash",
                                },
                                {
                                    "title": "Trade debtors",
                                    "value": 17472,
                                    "scorecardCategory": "Accounts Receivable"
                                },
                                {
                                    "title": "Other Current Asset",
                                    "value": 610474,
                                    "scorecardCategory: "None"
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
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Accumulated depreciation - Fixtures",
                                    "value": -246410,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Lease improvements - At cost",
                                    "value": 182405,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Accumulated depreciation - Lease",
                                    "value": -27927,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Office equipment",
                                    "value": 22194,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Accumulated amortisation - Office equipment",
                                    "value": -22194,
                                    "scorecardCategory: "None"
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
                                    "scorecardCategory": "Accounts Payable"
                                },
                                {
                                    "title": "GST payable control account",
                                    "value": 17743,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Input tax credit control account",
                                    "value": -16662,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Amounts withheld from salary & wages",
                                    "value": 24131,
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Superannuation Clearing",
                                    "value": 12198,
                                    "scorecardCategory: "None"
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
                                    "scorecardCategory": "Loans - Non Current"
                                },
                                {
                                    "title": "Hire purchase",
                                    "value": 49604,
                                    "scorecardCategory": "Loans - Non Current"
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
                                    "scorecardCategory: "None"
                                },
                                {
                                    "title": "Retained profits \/ (accumulated losses)",
                                    "value": 28032,
                                    "scorecardCategory: "None"
                                }
                            ]
                        }
                    ],
                    "values": [
                        {
                            "title": "Total Current Assets",
                            "value": 634271,
                            "scorecardCategory": "Total Current Assets"
                        },
                        {
                            "title": "Total Non-Current Assets",
                            "value": 48011,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Total Assets",
                            "value": 682282,
                            "scorecardCategory": "Total Assets"
                        },
                        {
                            "title": "Total Current Liabilities",
                            "value": 95249,
                            "scorecardCategory": "Total Current Liabilities"
                        },
                        {
                            "title": "Total Non-Current Liabilities",
                            "value": 558999,
                            "scorecardCategory: "None"
                        },
                        {
                            "title": "Total Liabilities",
                            "value": 654248,
                            "scorecardCategory": "Total Liabilities"
                        },
                        {
                            "title": "Net Assets",
                            "value": 28034,
                            "scorecardCategory: "None"
                        }
                    ]
                }
            ]
        }
    ]
}
```
