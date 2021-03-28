<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\BidPDF;

use PDF;
use URL;

class BidPDFController extends Controller
{
   use BidPDF;
   
   public static function generatePDF($application)
   {
      
       $host = request()->getHost();
       $tenant = tenancy()->findByDomain($host);
       $bid = $application->bid()->first();
      
      // dd($domain);
        
       // page 2
       $pdfData['your_broker'] = self::getYourBroker($application);
        
       // page 3
       $pdfData['your_goals'] = self::getYourGoals($application);
       
       // page 5
       $pdfData['selected_product'] = self::getSelectedProduct($application,'Primary');
       $pdfData['rationale_recommendation'] = self::getRationaleRecommendation($application);
       $pdfData['alternative'] = self::getSelectedProduct($application,'Alternative');
       
       //page 7
       $pdfData['loan_preferences'] = self::getLoanPreferences($application);
       
       // page 8
       $pdfData['full_transparency_p1'] = self::getFullTransparencyP1($application);
       
       // page 10
       $pdfData['full_transparency_p2'] = self::getFullTransparencyP2($application);
       
       // page 12
       $pdfData['how_we_calculated'] = self::getHowWeCalculated($application);
       
       // page 16
       $pdfData['applicants'] = self::getApplicants($application);

       // page 17 - 18
       $pdfData['borrower_summary'] = self::getBorrowerSummary($application);

       // page 19
       $pdfData['expenses'] = self::getExpenses($application);
       $pdfData['incomes'] = self::getIncomes($application);
       $pdfData['assets'] = self::getAssets($application);
       $pdfData['liabilities'] = self::getLiabilities($application);

       $pdfData['broker'] = self::getBrokerDetails($application);
       
      //  dd($pdfData); // for checking the data
      $pdfData =  [
        "your_broker" => [
          "Client Name" => "John Smith and Mary Smith",
          "Broker Name" => "Nicholas Tsiamis",
          "Broker Mobile" => "0418110001"
        ],
        "your_goals" => [
          "What are you looking to do?" => "Obtain a secured loan for personal use",
          "Immediate Goals and Objectives" => "Borrow $ 42,000.00 to purchase a  HONDA CR-V"
        ],
        "selected_product" =>  [
          "Lender Name" => "Plenti",
          "Lender Class" => "lender-logo-plenti",
          "Loan Term" => "60 Months",
          "Balloon Amount" => "$ 0.00",
          "Rate Range From" => "5.45",
          "Rate Range To" => "7.45",
          "Payment Range From" => "$ 604.16",
          "Payment Range To" => "$ 633.32",
          "Required Loan Amount" => "$ 30,000.00",
          "Loan Fees Amount" => "$ 1,149.00",
          "Total Loan Amount" => "$ 31,149.00",
          "Total Cost Range From" => "$ 36,249.81",
          "Total Cost Range To" => "$ 37,999.33"
        ],
        "rationale_recommendation" => [
          "Costs" => "The overall upfront cost of $750 for an application and $9 monthly account keeping fee falls in line with most other consumer loan lenders. However, they do not charge the applicant.",
          "Your Stated Priorities" => "The customer stated that they would like to have a competitive interest rate & not be charged any fees for making additional repayments or paying their consumer car loan out early than the loan term.",
          "Your Stated Needs and Objectives" => "Plenti will allow Ben to refinance his current lease from St George which not all lenders will do.",
          "Your Personal Circumstances" => "The customer's personal circumstances have been considered, including their desire to refinance their current home loan which by reducing these repayments will help with the servicing when they lodge an application for their home loan.",
          "Other" => "In addition to the above considerations, I have considered who will give the best chance of approval."
        ],
        "alternative" =>  [
          "Lender Name" => "Wisr Auto",
          "Lender Class" => "lender-logo-wisr",
          "Loan Term" => "60 Months",
          "Balloon Amount" => "$ 0.00",
          "Rate Range From" => "5.64",
          "Rate Range To" => "7.64",
          "Payment Range From" => "$ 596.73",
          "Payment Range To" => "$ 625.95",
          "Required Loan Amount" => "$ 30,000.00",
          "Loan Fees Amount" => "$ 1,135.00",
          "Total Loan Amount" => "$ 31,135.00",
          "Total Cost Range From" => "$ 35,803.72",
          "Total Cost Range To" => "$ 37,557.30",
          "Alternative Summary" => "Liberty was not selected as the primary lender due to my experience and conversation with Plenti and their willingness to refinance consumer loans which most consumer lenders do not do.",
        ],
        "loan_preferences" =>  [
          "Lender Preference" => "Plenti",
          "Why this Lender?" => "This is for a refinance and not all lenders refinance a vehicle for consumer finance.",
          "Budgeted Payment Amount" => "$ 600.00",
          "Repayment Frequency" => "Monthly",
          "Preferred Loan Term" => "36 months",
          "Balloon Amount" => "$ 1.00",
          "Additional Payments" => "They would like to",
          "When do you need the money/vehicle" => "As soon as possible",
          "Private sale/dealership sale" => "Dealer",
          "Rate your priorities" => "[Low Early Payout Fees,Lowest Repayments,Fast Settlement,Loan Flexibility,Maximum Pre-Approval Limit]",
          "Other priorities" => "Not at this time.",
          "loan_product" => "Consumer Asset"
        ],
        "full_transparency_p1" => [
          "Origination Fee" => "$ 650.00",
          "Business Name" => "Lel Finance Pty Ltd",
          "loan_product" => "Individual",
        ],
        "full_transparency_p2" =>  [
          "Setup and Risk Fees" => "$ 499.00",
          "PPSR Fee" => "$ 0.00",
          "Total Bank Fees" => "$ 998.00",
          "Credit available after all fees" => "$ 30,000.00",
          "Monthly AKF" => "$ 9.90",
          "Origination Fee" => "$ 650.00",
          "Brokerage Commission From" => "$ 0.00",
          "Brokerage Commission To" => "$ 1,478.34",
          "Partner Name" => "Not Applicable",
          "Referral Fee Estimate" => "$ 0.00",
          "loan_product" => "Individual"
        ],
        "how_we_calculated" =>  [
          "Purchase & Payout Amount" => "$ 57,000.00",
          "Deposit & Trade in Amount" => "$ 15,000.00",
          "Required Loan Amount" => "$ 30,000.00",
          "Total Bank Fees" => "$ 998.00",
          "Origination Fee" => "$ 650.00",
          "Total Amount Financed" => "$ 31,648.00",
          "Preferred Supplier Type" => "Dealer",
          "Have found the asset?" => "No",
          "Vehicle Preference Type" => "Mitsubishi Trito",
          "loan_product" => "Individual"
        ],
        "applicants" => [
          0 => [
            "firstname" => "John",
            "lastname" => "Smith",
            "address" => "89 Jarrah Way Albion Park Rail New South Wales Australia"
          ],
          1 => [
            "firstname" => "Mary",
            "lastname" => "Smith",
            "address" => "89 Jarrah Way Albion Park Rail New South Wales Australia"
          ]
         ],
        "borrower_summary" => [
          "John Smith" => [
            "personal_details" => [
              "name" => "John Smith",
              "dob" => "05 May 1990",
              "gender" => "Male",
              "marital_status" => "Married"
            ],
            "identification" => [
              "drivers_licence_number" => "C1001",
              "bank_account" => null
            ],
            "contact" => [
              "home" => "0413688492",
              "business" => "",
              "mobile" => "0413688492",
              "email" => "johnsmith@emailaddress.com"
            ],
            "citizenship" => [
              "citizenship" => "Australia",
              "visa" => null
            ],
            "dependants" => [
              "dependants" => null,
            ],
            "address_history" => [
              0 => [
                "address" => "89 Jarrah Way Albion Park Rail New South Wales Australia",
                "date" => "01 Jan 2016",
                "status" => "Current"
              ],
              1 => [
                "address" => "123 South Road Thebarton South Australia Australia",
                "date" => "19 Jun 1993 - 31 Dec 2015",
                "status" => "Previous"
              ]
            ],
            "employment_history" => [
                "Current" => [
                  0 => [
                    "record_type" => "PAYG Employment",
                    "job_title" => "API Tester",
                    "employer_name" => "Money Matters",
                    "from" => "29 Oct 2016 - Current",
                    "employment_situation" => "Current",
                    "employer_job_status" => "Full-Time"
                  ]
                ],
                "Secondary" => [
                  0 => [
                    "record_type" => "Investment Income - Rental Income",
                    "job_title" => null,
                    "employer_name" => null,
                    "from" => "28 Dec 2020 - Secondary",
                    "employment_situation" => "Secondary",
                    "employer_job_status" => null
                  ]
                ],
                "Previous" => []
            ]
        ],
          "Mary Smith" => [
            "personal_details" => [
              "name" => "Mary Smith",
              "dob" => "29 Dec 1988",
              "gender" => "Female",
              "marital_status" => "Married"
            ],
            "identification" => [
              "drivers_licence_number" => "C1029",
              "bank_account" => null
            ],
            "contact" => [
              "home" => "0413688429",
              "business" => "",
              "mobile" => "0413688429",
              "email" => "marysmith@emailaddress.com"
            ],
            "citizenship" => [
              "citizenship" => "Australia",
              "visa" => null
            ],
            "dependants" => [
              "dependants" => null,
            ],
            "address_history" => [
              0 => [
                "address" => "89 Jarrah Way Albion Park Rail New South Wales Australia",
                "date" => "01 Jan 2016",
                "status" => "Current"
              ],
              1 => [
                "address" => "321 Kent Street Sydney New South Wales Australia",
                "date" => "29 Dec 1991 - 31 Dec 2015",
                "status" => "Previous"
              ]
            ],
            "employment_history" => [
                "Current" => [
                  0 => [
                    "record_type" => "PAYG Employment",
                    "job_title" => "Accountant",
                    "employer_name" => "Finance Me!",
                    "from" => "29 Oct 2020 - Current",
                    "employment_situation" => "Current",
                    "employer_job_status" => "Full-Time"
                  ],
                ],
                "Secondary" => [
                  0 => [
                    "record_type" => "Investment Income - Rental Income",
                    "job_title" => null,
                    "employer_name" => null,
                    "from" => "28 Dec 2020 - Secondary",
                    "employment_situation" => "Secondary",
                    "employer_job_status" => null,
                  ],
                ],
                "Previous" => [
                  0 => [
                    "record_type" => "PAYG Employment",
                    "job_title" => "Accountant",
                    "employer_name" => "Finance Them!",
                    "from" => "29 Oct 2015 - 29 Oct 2015",
                    "employment_situation" => "Previous",
                    "employer_job_status" => "Full-Time",
                  ]
                ]
            ]
          ]
        ],
        "expenses" =>  [
          0 => [
            "Type" => "Food & Clothing",
            "Amount" => "$ 0.00"
          ],
          1 => [
            "Type" => "Transport",
            "Amount" => "$ 0.00"
          ],
          2 => [
            "Type" => "Utilities & Rates",
            "Amount" => "$ 0.00"
          ],
          3 => [
            "Type" => "Lifestyle",
            "Amount" => "$ 0.00"
          ],
          4 => [
            "Type" => "Tv & Communications",
            "Amount" => "$ 0.00"
          ],
          5 => [
            "Type" => "Child Care Fees",
            "Amount" => "$ 0.00"
          ],
          6 => [
            "Type" => "Family Maintenance",
            "Amount" => "$ 0.00"
          ],
          7 => [
            "Type" => "Insurance",
            "Amount" => "$ 0.00"
          ],
          8 => [
            "Type" => "Education",
            "Amount" => "$ 0.00"
          ],
          9 => [
            "Type" => "Other Expenses",
            "Amount" => "$ 0.00"
          ],
          "Monthly Total" => "$ 0.00"
        ],
        "incomes" => [
          "John" => [
            1 => [
              "Type" => "PAYG Employment",
              "Who" => "John",
              "Frequency" => "Monthly",
              "Amount" => "$ 0.00"
            ],
            4 => [
              "Type" => "Investment Income - Rental Income",
              "Who" => "John",
              "Frequency" => "Monthly",
              "Amount" => "$ 0.00"
            ]
        ],
          "Mary" => [
            3 => [
              "Type" => "PAYG Employment",
              "Who" => "Mary",
              "Frequency" => "Monthly",
              "Amount" => "$ 0.00"
            ],
         ],
          "Monthly Total" => "$ 0.00"
        ],
        "assets" => [
          "John" => [
            1 => [
              "Type" => "Property - Investment - Investment Property",
              "Who" => "John",
              "Value" => "$ 599,000.00"
            ],
            2 => [
              "Type" => "Cash in Bank - Personal Account",
              "Who" => "John",
              "Value" => "$ 290,000.00"
            ]
         ],
          "Total" => "$ 889,000.00"
        ],
        "liabilities" => [
          "John" => [
            1 => [
              "Type" => "Loan - Real Estate - Mortgage - Investment",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 99,000.00",
              "Credit Limit" => "$ 0.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            2 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            3 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            4 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            5 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            6 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            7 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            8 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            8 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            9 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            10 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            11 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            12 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            13 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            14 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            15 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ],
            16 => [
              "Type" => "Cards & Credit - Credit Card",
              "Who" => "John",
              "Financial Institution" => "St. George",
              "Amount Owing" => "$ 1,500.00",
              "Credit Limit" => "$ 15,000.00",
              "Monthly Payment" => "$ 2,000.00",
              "TBPO" => "Yes"
            ]
        ],
          "Total Amount Owing" => "$ 100,500.00",
          "Total Credit Limit" => "$ 15,000.00",
          "Monthly Total Expense" => "$ 4,000.00"
    ],
        "broker" => [
          "account" => [
            "name" => "Nicholas Tsiamis",
            "partner_name" => "Lel Finance Pty Ltd",
            "full_address" => "6/74 Kembla Street, Wollongong NSW 2500 Australia",
            "credit_auth_details" => "Credit Representative Number: 465756",
            "abn" => "99642726743"
          ],
          "licensee" => [
            "name" => "Loan Market Pty Ltd",
            "full_address" => "Level 26/111 Eagle Street, BRISBANE CITY QLD 4000 Australia",
            "abn" => "89105230019",
            "email" => "compliance@loanmarket.com.au",
            "number" => "Australian Credit License Number: 390222"
          ],
          "legal_entity_name" => "Lel Finance Pty Ltd",
          "branding_color" => null,
          "logo_url" => null
        ]
    ];
      // PDF Generation
       
       $applicant_firstname = $pdfData['applicants'][0]['firstname'];
       $applicant_lastname = $pdfData['applicants'][0]['lastname'];
       
       $filename = "GamePlan-".$applicant_firstname." ".$applicant_lastname."-".date('M-d-Y').".pdf";
      //  $filepath = storage_path() . "/app/bid/" . $request->route('guid') . "/".$filename;
       $filepath = "tenant/".$tenant->id."/files/bids/".$application->guid."/".$filename;
       
       if (file_exists($filepath)) {
           unlink ($filepath);
       }
        
       $pdf = PDF::loadView('bid.app-pdf', compact('pdfData'));

       $pdf->setPaper('a4');
       $pdf->setOption('margin-left', 0)
           ->setOption('margin-right', 0)
           ->setOption('margin-top', 0)
           ->setOption('margin-bottom', 0)
           ->setOption('dpi', 96)
           ->setOption('disable-smart-shrinking', true)
           ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));
       $pdf->save($filepath);
       
       $bid->file_url = URL::to('/'.$filepath);
       $bid->save();
 
   }
}
