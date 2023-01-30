<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Http\Helpers\CommonHelpers;
use PDF;

class GenerateBidPDFTestController extends Controller
{
    const CONFIG_PATH_WINDOWS = 'storage\app\dat\tests';

    const CONFIG_PATH_LINUX = 'storage/app/dat/tests';

    public function index()
    {
        $pdfData = [
            'your_broker' => [
                'Client Name' => 'John Smith',
                'Broker Name' => 'Ryan Paul McCallum',
                'Broker Mobile' => '0437912379',
            ],
            'your_goals' => [
                'What are you looking to do?' => 'Obtain a secured loan for personal use',
                'Immediate Goals and Objectives' => 'Borrow $ 42,000.00 to purchase a  HONDA CR-V',
            ],
            'selected_product' => [
                'Lender Name' => 'Plenti',
                'Lender Class' => 'lender-logo-plenti',
                'Loan Term' => '60 Months',
                'Balloon Amount' => '$ 0.00',
                'Rate Range From' => '5.45',
                'Rate Range To' => '7.45',
                'Payment Range From' => '$ 604.16',
                'Payment Range To' => '$ 633.32',
                'Required Loan Amount' => '$ 30,000.00',
                'Loan Fees Amount' => '$ 1,149.00',
                'Total Loan Amount' => '$ 31,149.00',
                'Total Cost Range From' => '$ 36,249.81',
                'Total Cost Range To' => '$ 37,999.33',
            ],
            'rationale_recommendation' => [
                'Costs' => 'The overall upfront cost of $750 for an application and $9 monthly account keeping fee falls in line with most other consumer loan lenders. However, they do not charge the applicant.',
                'Your Stated Priorities' => 'The customer stated that they would like to have a competitive interest rate & not be charged any fees for making additional repayments or paying their consumer car loan out early than the loan term.',
                'Your Stated Needs and Objectives' => 'Plenti will allow Ben to refinance his current lease from St George which not all lenders will do.',
                'Your Personal Circumstances' => "The customer's personal circumstances have been considered, including their desire to refinance their current home loan which by reducing these repayments will help with the servicing when they lodge an application for their home loan.",
                'Other' => 'In addition to the above considerations, I have considered who will give the best chance of approval.',
            ],
            'alternative' => [
                'Lender Name' => 'Wisr Auto',
                'Lender Class' => 'lender-logo-wisr',
                'Loan Term' => '60 Months',
                'Balloon Amount' => '$ 0.00',
                'Rate Range From' => '5.64',
                'Rate Range To' => '7.64',
                'Payment Range From' => '$ 596.73',
                'Payment Range To' => '$ 625.95',
                'Required Loan Amount' => '$ 30,000.00',
                'Loan Fees Amount' => '$ 1,135.00',
                'Total Loan Amount' => '$ 31,135.00',
                'Total Cost Range From' => '$ 35,803.72',
                'Total Cost Range To' => '$ 37,557.30',
                'Alternative Summary' => 'Liberty was not selected as the primary lender due to my experience and conversation with Plenti and their willingness to refinance consumer loans which most consumer lenders do not do.',
            ],
            'loan_preferences' => [
                'Lender Preference' => 'Plenti',
                'Why this Lender?' => 'This is for a refinance and not all lenders refinance a vehicle for consumer finance.',
                'Budgeted Payment Amount' => '$ 600.00',
                'Repayment Frequency' => 'Monthly',
                'Preferred Loan Term' => '36 months',
                'Balloon Amount' => '$ 1.00',
                'Additional Payments' => 'They would like to',
                'When do you need the money/vehicle' => 'As soon as possible',
                'Private sale/dealership sale' => 'Dealer',
                'Rate your priorities' => null,
                'Other priorities' => 'Not at this time.',
                'loan_product' => 'Consumer Asset',
            ],
            'full_transparency_p1' => [
                'Origination Fee' => '$ 650.00',
                'Business Name' => 'Homeward Finance Pty Ltd',
                'loan_product' => 'Individual',
            ],
            'full_transparency_p2' => [
                'Setup and Risk Fees' => '$ 499.00',
                'PPSR Fee' => '$ 0.00',
                'Total Bank Fees' => '$ 998.00',
                'Credit available after all fees' => '$ 30,000.00',
                'Monthly AKF' => '$ 9.90',
                'Origination Fee' => '$ 650.00',
                'Brokerage Commission From' => '$ 0.00',
                'Brokerage Commission To' => '$ 1,478.34',
                'Partner Name' => 'Not Applicable',
                'Referral Fee Estimate' => '$ 0.00',
                'loan_product' => 'Individual',
            ],
            'how_we_calculated' => [
                'Purchase & Payout Amount' => '$ 2,000.00',
                'Deposit & Trade in Amount' => '$ 0.00',
                'Required Loan Amount' => '$ 30,000.00',
                'Total Bank Fees' => '$ 998.00',
                'Origination Fee' => '$ 650.00',
                'Total Amount Financed' => '$ 31,648.00',
                'Preferred Supplier Type' => 'Dealer',
                'Have found the asset?' => 'No',
                'Vehicle Preference Type' => 'Mitsubishi Trito',
                'loan_product' => 'Individual',
            ],
            'applicants' => [
                0 => [
                    'firstname' => 'John',
                    'lastname' => 'Smith',
                    'address' => '89 Jarrah Way Albion Park Rail New South Wales Australia',
                ],
            ],
            'borrower_summary' => [
                'John Smith' => [
                    'personal_details' => [
                        'name' => 'John Smith',
                        'dob' => '05 May 1990',
                        'gender' => 'Male',
                        'marital_status' => 'Single',
                    ],
                    'identification' => [
                        'drivers_licence_number' => '3',
                        'bank_account' => null,
                    ],
                    'contact' => [
                        'home' => '0413688492',
                        'business' => '',
                        'mobile' => '0413688492',
                        'email' => 'johnsmith@emailaddress.com',
                    ],
                    'citizenship' => [
                        'citizenship' => 'Australia',
                        'visa' => null,
                    ],
                    'dependants' => [
                        'dependants' => null,
                    ],
                    'address_history' => [
                        0 => [
                            'address' => '89 Jarrah Way Albion Park Rail New South Wales Australia',
                            'date' => null,
                            'status' => 'Current',
                        ],
                    ],
                    'employment_history' => [
                        0 => [
                            'record_type' => 'PAYG Employment',
                            'job_title' => 'API Tester',
                            'employer_name' => 'Money Matters',
                            'start_date' => '29 Oct 2016',
                            'end_date' => null,
                            'employment_situation' => 'Current',
                            'employer_job_status' => 'Full-Time',
                            'address' => [
                                0 => null,
                            ],
                        ],
                        1 => [
                            'record_type' => 'Rental Income',
                            'job_title' => null,
                            'employer_name' => null,
                            'start_date' => null,
                            'end_date' => null,
                            'employment_situation' => 'Secondary',
                            'employer_job_status' => null,
                            'address' => [
                                0 => '35 King William Road Unley South Australia Australia',
                            ],
                        ],
                    ],
                ],
            ],
            'expenses' => [
                'John' => [
                    0 => [
                        'Type' => 'Food & Clothing',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    1 => [
                        'Type' => 'Transport',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    2 => [
                        'Type' => 'Utilities & Rates',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    3 => [
                        'Type' => 'Lifestyle',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    4 => [
                        'Type' => 'Tv & Communications',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    5 => [
                        'Type' => 'Child Care Fees',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    6 => [
                        'Type' => 'Family Maintenance',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    7 => [
                        'Type' => 'Insurance',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    8 => [
                        'Type' => 'Education',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                    9 => [
                        'Type' => 'Other Expenses',
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                ],
                'Monthly Total' => '$ 0.00',
            ],
            'incomes' => [
                'John' => [
                    0 => [
                        'Type' => 'PAYG Employment',
                        'Income Situation' => null,
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 90,000.00',
                    ],
                    1 => [
                        'Type' => 'Rental Income',
                        'Income Situation' => null,
                        'Ownership' => 'John',
                        'Frequency' => 'Monthly',
                        'Amount' => '$ 0.00',
                    ],
                ],
                'Monthly Total' => '$ 90,000.00',
            ],
            'assets' => [
                'John' => [
                    0 => [
                        'Type' => 'Investment Property',
                        'Details' => null,
                        'Ownership' => 'John',
                        'Value' => '$ 0.00',
                    ],
                    1 => [
                        'Type' => 'Personal Account',
                        'Details' => null,
                        'Ownership' => 'John',
                        'Value' => '$ 0.00',
                    ],
                ],
                'Total' => '$ 0.00',
            ],
            'liabilities' => [
                'John' => [
                    0 => [
                        'Type' => 'Mortgage - Investment',
                        'Amount Financed' => '$ 499,000.00',
                        'Amount Owing' => '$ 99,000.00',
                        'Credit Limit' => '$ 0.00',
                        'Description Other' => null,
                        'Lender' => 'St. George',
                        'Interest Rate' => '1%',
                        'Liability Description' => 'Mortgage investment liability',
                        'Loan Account Number' => '12345678',
                        'Mortgage Structure' => 'Variable',
                        'Other Institution' => 'PMA',
                        'To Be Paid Out' => 'Yes',
                    ],
                    1 => [
                        'Type' => 'Credit Card',
                        'Amount Financed' => '$ 0.00',
                        'Amount Owing' => '$ 1,500.00',
                        'Credit Limit' => '$ 15,000.00',
                        'Description Other' => null,
                        'Lender' => 'St. George',
                        'Interest Rate' => '0%',
                        'Liability Description' => 'Credit card liability',
                        'Loan Account Number' => null,
                        'Mortgage Structure' => null,
                        'Other Institution' => 'ZNA',
                        'To Be Paid Out' => 'Yes',
                    ],
                ],
                'Monthly Total' => '$ 4,000.00',
            ],
            'broker' => [
                'account' => [
                    'name' => 'Ryan McCallum',
                    'partner_name' => 'Homewd Finance Pty Ltd',
                    'full_address' => '121 Unley Road, UNLEY SA 5061 Australia',
                    'credit_auth_details' => 'Credit Representative Number: 401709',
                    'abn' => '16641670519',
                ],
                'licensee' => [
                    'name' => 'LM Broker Services Pty Ltd',
                    'full_address' => 'Level 26/111 Eagle Street, BRISBANE QLD 4000 Australia',
                    'abn' => '67632405504',
                    'email' => 'compliance@loanmarket.com.au',
                    'number' => 'Australian Credit License Number: 517192',
                ],
                'legal_entity_name' => 'Homeward Finance Pty Ltd',
                'branding_color' => '#0a0f5a',
                'logo_url' => 'https://s3-ap-southeast-2.amazonaws.com/lm-shared-assets/BYOB/HomewardFinance-V-RGB-onBlue_07-08-50-30776.png',
            ],
        ];

        $pdfData = $this->createDummyData(); // app data

        //$pdf = PDF::loadView('bid.app-pdf', compact('pdfData'));
        $pdf = PDF::loadView('pdf.application-pdf', compact('pdfData'));
        $pdf->setOption('margin-left', 0)
        ->setOption('margin-right', 0)
        ->setOption('margin-top', 0)
        ->setOption('margin-bottom', 0)
        ->setOption('dpi', 96)
        ->setOption('disable-smart-shrinking', true)
        ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));

        return $pdf->setPaper('a4')->stream('test.pdf'); //for testing purpose

        //return view('pdf.application-pdf', compact('pdfData'));
    }

    private function createDummyData()
    {
        $path = CommonHelpers::isWindows() ? self::CONFIG_PATH_WINDOWS.'\application_pdf.json' : self::CONFIG_PATH_LINUX.'/application_pdf.json';
        $dummyPath = base_path($path);
        //$dummyData = include($dummyPath); //* uncomment this if you want to test the app pdf

        $dummyData = json_decode(file_get_contents($dummyPath), true); //* comment this if you want to test app pdf
        //dd($dummyData);
        return $dummyData;
    }
}
