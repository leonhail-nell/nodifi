export const BrokerHubOutput = [
  {
    name: 'ACL',
    logo: 'lender-logo-acl',
    categories: ['subprime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '90358860252',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: '18+',
              summary: 'Applicant must be atleast 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: '20 Years at End of Term',
              summary: 'Maximum 20 years at end of term (Exceptions for 4x4 Diesel Vehicles)',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Green Light Auto prefer an established file, but will consider a new file',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Motor Vehicles Only',
              summary: 'Motor Vehicles Only**\n\n**Will accept repairable write-offs, imports and car loan refinances',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'No Balloon payment allowed',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Only required if client's Negative score is less than 500 \n\nACL do not accept manual bank statements\n\nNeed good conduct - no evidence of regular direct debit dishonours and/or days in arrears.",
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Bankruptcy must be discharged within last 12 months \n\n1 day discharge, treated as 400 Credit score. Max Based on profile and credit score',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Affordable Car Loans"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Allowed and does not have a set maximum that is an instant Knockout. \n\nWill look at both paid and unpaid court actions and will be considered based on the overall strength of the rest of the applicants profile',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Maximum 8',
              summary:
                'As Long As Negative Credit Score Above 400 And No Other Adverse Risk Indicators (refer Product Guide) Assessment Can Proceed',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 300',
              summary:
                'Equifax Apply Negative Score of 400 (unless homeowner,\nprevious ACL customer or discharged bankrupt).\n\nUse Equifax Negative data. \nEquifax Apply Negative Score <400: 80% Max LVR',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Any',
              summary:
                'As Long As Negative Credit Score Above 400 And No Other Ari’s (refer Product Guide) Assessment Can Proceed',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Drivers License required, unless vehicle is being driven by spouse , carer or immediate family members living at the same address',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Nil',
              summary: 'ACL has no early termination fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'ACL does not offer Electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time:\n• Minimum 1 month*\n\nPart time:\n• Minimum 1 month*\n\nCasual:\n• Minimum 3 months\n• Will take up to 90% if employed for less than 12 months\n• Will take up to 80% if employed for less than 6 months\n\nSeasonal:\n• Minimum 6 Months\n• Will take up to 90% and NEGATIVE APPLY SCORE MUST BE 700+\n\nSelf Employed:\nOnly Applicants with a sole trader ABN, sub-contracting to one main contractor andhave a Equifax Negative Apply credit score of 700 or more will be considered. Applicants will need to provide:\n•Two (2) most recent Tax Returns.\n•Minimum 3 months bank statements evidencing regular income;\n•1 corresponding Invoice; and\n•Declaration of business expenses.\n\n*If on probation, previous employment must be in the same industry. Otherwise, the minimum employment period is 3mths. Will not complete an employment check',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'ACL will consider first time lends - will be capped at $15k',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$10,000 - $100,000',
              summary: '$10,000 - $100,000',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24- 60mths',
              summary:
                'Minimum 24 Months \nMaximum 60 Months\n\nMaximum loan term may be scaled back based on applicants credit score',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Maximum LTV of 160% Retail value \n\n• Total amount of credit < $30k - 160% max LVR\n• Total amount of credit > $30k  - 140% max LVR\n• Bridging Visas, repairable write-offs and remote locations - 80% max LVR\n• Equifax Negative Credit Score <400 - 80% max LVR',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Must fit within LVR of 160%',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Spouse/Partner Financial Contribution Declaration',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will assess with multiple but only 1 at settlement',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will assist applicants with payday loans, but one pay day lender at settlement',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Private sale Invoice, noting the following:\n\nBuyers Details – Applicant’s full name and residential address\nVendor Details – Sellers full name and residential address\nVehicle Description – Make, Model, Colour, Compliance Date, Build Date, VIN, Engine number, Registration & Km’s\nVehicle price, Deposit, and balance payable\nBank Details - Vendors Name, BSB, Account Number, Financial Institute\nFull name- Date and Signature of both Buyer and Vendor\n\nPhotos of Vehicle:\n\nPhoto of Odometer (Dashboard showing instrument cluster including current odometer reading)\nVin Plate\nPhoto of Exterior - Front, Back, Driver's side & Passenger side\nPhoto of Interior – (showing transmission)\n \nVendors details:\n\nCopy of driver’s license\nVendors contact number (we confirm banking)\n Bank statement showing BSB, Account Number and Vendor’s name\n\nRego and Roadworthy:\n\nCurrent Registration\nCopy of Roadworthy Cert or Safety check (Only required if based in ACT/VIC/QLD)\nNon-mandated Road Worthy States:\n* Mechanical Inspection A recent and comprehensive mechanical inspection report attesting to the vehicle’s overall condition and compliance with safety standards; or\n* Log Book Service History Evidence of recent service history based on manufacturers requirements",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Refinancing Available\n\nVehicles being re-financed will require either a Mechanical Inspection or Log Book Service History',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Urban',
              summary: 'Yes RA4 & RA5 80% LVR. CAN GO TO 120% FOR RA4',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nOvernight Transfer\n\nBefore Loan Documents:\n\nTax Invoice from Dealership - please provide the dealership contact details\n\n1 x Proof of address document (i.e. utility bill, government issued statement, tenancy/rental agreement, or front page of a bank statement). Please ensure it is from within the last 3 months\n\nRequired For Settlement:\n\nAll documents signed and returned - elctronic sign\n\nVerification of ID – Drivers License needs to be certified which can be certified by a JP/Postal Officer/Bank Officer/Accountant/Police Officer/Pharmacist\n\nProvide Certificate of Currency - Listing "Affordable Car Loans as the Interested Party". Market or Agreed Value on Insurance must be within 20% of the Purchase Price\n\nPlease Note: Approval is valid for 28 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealerships contact details so we can arrange to begin the final stages\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension\nAus Study\nBonus/Commission\nCarers Allowance\nChild Support (Private)\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFamily Tax A\nFamily Tax B\nInterest/Dividends\nLarge Family Supplement\nMaternity Leave\nNewStart\nOverseas Income\nOverseas Pension\nOvertime\nParental Leave\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income\nSalary Sacrifice\nSelf Funded Retirees\nSickness Allowance\nSingle Parenting Payment\nSuperannuation\nWidow Allowance\nWork Cover\nYouth Allowance",
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips - must be within the last 30 days\nSelf Employed: Most recent Tax return or BAS Statements if operating 12+ months OR 3months bank statements, 1 corrosponding invoice and declaration of business expenses \nRental Income: Current signed rental agreement or x2 most recent rental statements showing gross income\nCentrelink: Most recent Centrelink Income Statement - must show previous and future entitlements\n\nBank Statements\nIf Equifax Apply Negative credit score >600 - Not Required\n\nIf Equifax Apply Negative credit score is between 500 - 599, and customers weekly surplus is below $240 per week before the new loan repayment - Bank Statements Required\n\nIf Equifax Apply Negative credit score less than 600 - Bank Statements Required\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSpouse/Partner Financial Contribution Declaration',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: 'No Tiering',
              summary:
                'Based on Negative credit score and other factors such as: \nAge\nResidential status \nMarital status \nTime at employment \nTime at address.',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: 'Affordable Car Loans does not upgrade profiles',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Temporary visa holders must have a minimum of 25 months\nremaining until their visa expires\n\nSOME Bridging Visas accepted. Must be applying for Permanent Residency (including Partner Visa)\n820 visa is acceptable and under the bridging Visa rules therefore subject to 80% LVR \n\nNormal Employment guidelines must be met, along with:\n•Minimum negative credit score of 500 \n• No more than 1 adverse risk indicator (see product guide)\n• Visa status must be confirmed in submission notes, along with an immigration letter and passport. \n• Max LVR 80% for all visa applicants\n\nAll other bridging visas excluded (if not applying for permanent residency)\n\nPLEASE NOTE: \n• Applicants with less than a 6-month gap between visa expiry and the loan maturity date may be subject to Interest Rate Loading. \n• Bridging visas/820 and 491 require a minimum credit score of 500.',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'brokers@aclgroup.com.au',
          phone: '1300782226',
          position: null,
        },
        {
          name: 'Application Submission',
          type: 'Broker Support',
          email: 'apply@aclgroup.com.au',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'help@aclgroup.com.au',
          phone: '1300851119',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Lesley Wilkinson',
            type: 'Individual',
            email: 'lesleyw@aclgroup.com.au',
            phone: '0434 571 926',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Adam Collins',
            type: 'Individual',
            email: 'adamc@aclgroup.com.au',
            phone: '0410 589 705',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Alex Bank',
    logo: 'lender-logo-alexbank',
    categories: [],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '204343390320',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: '18 - 65',
              summary:
                "Minimum:18 years old\n\nApplicant can't be over 65 without sufficient explanation of how repayemnts will be made within the proposed loan term",
            },
            unsecured: {
              label: '18 - 65',
              summary:
                "Minimum:18 years old\n\nApplicant can't be over 65 without sufficient explanation of how repayemnts will be made within the proposed loan term",
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Up to 7 years old',
              summary: 'Up to 7 years old at the start of the loan term',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'See Below',
              summary: 'Will accept 1 day old credit files - need to have a score',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Cars Only',
              summary: 'Cars Only',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Loans Currently in arrears\nCredit score under 550\nCentrelink Only\nNo Credit File\nMore than 2 active payday loans',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'No balloons accepted',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                '3 mths Bank Statements required \n\nGambling cant be more than 6% of net income\n\n<= 3 dishonours or overdraws within the last 3 months accross all accounts - can still be considered for lending as long as they were all made up to date within quick fashion and supported by suitable explanation\n\n>3 dishonours or overdraws within the last 3 months accross all accounts - an exception would be required\n\nAny loans currently in arrears - straight decline\n\nNo Collections payments can be evident\n\nNo more than 2 payday loans evident\n\nA customer with a Tax Debt will be referred for further review, not a straight knockout',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Gambling cant be more than 6% of net income\n\n<= 3 dishonours or overdraws within the last 3 months accross all accounts - can still be considered for lending as long as they were all made up to date within quick fashion and supported by suitable explanation\n\n>3 dishonours or overdraws within the last 3 months accross all accounts - an exception would be required\n\nAny loans currently in arrears - straight decline\n\nNo Collections payments can be evident\n\nNo more than 2 payday loans evident\n\nA customer with a Tax Debt will be referred for further review, not a straight knockout',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'No',
              summary: 'Current bankrupts, or bankruptcy on file not acceptable',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Current bankrupts, or bankruptcy on file not acceptable',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Yes',
              summary: '"Alex Bank" listed as financial interest',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Expand to see more',
              summary:
                'Paid court actions under $500 can be excepted, as long as credit score meets requirements.\n\nContact BDM to discuss before submission.',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary: 'Policy is purely based on Credit Score',
            },
            unsecured: {
              label: 'No Limit',
              summary: 'Policy is purely based on Credit Score',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Alex Bank use Comprehensive Score Only\n\nBroker must run a credit file and upload with application\nAlex Bank then run a \'Hard Score\' at time of application\n\nRegardless of the "soft score" run by the broker, applications will not proceed if the Equifax\nComprehensive "hard score" run by Alex Bank is under 550.\n\nWhere an applicant has an Equifax Comprehensive "soft score" under 600, it is highly likely the\n"hard score" enquiry by Alex Bank will bring them under our minimum requirement of 550 and be\nauto-declined by our system. Please discuss these applicants with Alex Bank before submitting.\n\nBroker needs to upload clients Equifax credit file at submission, otherwise, Alex Bank will use the score after their enquiry which could impact their rate',
            },
            unsecured: {
              label: 'See More',
              summary:
                'Alex Bank use Comprehensive Score Only\n\nBroker must run a credit file and upload with application\nAlex Bank then run a \'Hard Score\' at time of application\n\nRegardless of the "soft score" run by the broker, applications will not proceed if the Equifax\nComprehensive "hard score" run by Alex Bank is under 550.\n\nWhere an applicant has an Equifax Comprehensive "soft score" under 600, it is highly likely the\n"hard score" enquiry by Alex Bank will bring them under our minimum requirement of 550 and be\nauto-declined by our system. Please discuss these applicants with Alex Bank before submitting.\n\nBroker needs to upload clients Equifax credit file at submission, otherwise, Alex Bank will use the score after their enquiry which could impact their rate',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'No set policy',
              summary: 'No set policy on this',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary:
                'Paid defaults under $500 can be accepted, as long as credit score meets requirements.\n\nContact BDM to discuss before submission.',
            },
            secured: {
              label: 'Expand to see more',
              summary:
                'Paid defaults under $500 can be accepted, as long as credit score meets requirements.\n\nContact BDM to discuss before submission.',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'See More',
              summary: 'Full and Provisional only, no learners',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No early termination fees',
            },
            unsecured: {
              label: 'Nil',
              summary: 'No early termination Fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Full or Part Time\nMinimum 3mths \n\nCasual\n6mth Minimum \n\nContract PAYG \nMinimum 3mths\n\nSelf-Employed \nMust have been self-employed for one full financial year\n\nUnacceptable Employment:\nSeasonal\nSelf-employed clients less than 1 year \nRetired (pension)\nRetired (Self-funded)\nNot Employed (unemployed or home duties)',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Full or Part Time\nMinimum 3mths \n\nCasual\n6mth Minimum \n\nContract PAYG \nMinimum 3mths\n\nSelf-Employed \nMust have been self-employed for one full financial year\n\nUnacceptable Employment:\nSeasonal\nSelf-employed clients less than 1 year \nRetired (pension)\nRetired (Self-funded)\nNot Employed (unemployed or home duties)',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Will accept day 1 credit files',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will accept day 1 credit files',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'Not accepting Joint applications',
              summary:
                'Not accepting joint applications \n\nUp to 100% of spouse income can be used to offset household expenses. Must be verified with 90 days bank statements or most recent payslip',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$2100 - $50,000',
              summary:
                'Unsecured: $2,100 - $50,000\n\nSecured: $2,100 - $100,000\n\nNo capping on lend amount for clients living with parents/not asset backed etc - they can borrow whatever they service for',
            },
            secured: {
              label: 'See More',
              summary:
                'Lower of:\n• $100,000;\n• 120% of security valuation; and\n• Balance of purchase price after any deposit which has been paid.',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Acceptable Loan Purposes:\n• Refinance \n• Motor Vehicle Purchase\n• Recreational vehicle purchase\n• Home Improvements\n• Unsecured debt refinance\n• Debt Consolidation\n• Lifestyle (ie education fees, travel, wedding, household goods)\n• Medical Expenses\n• Payment of event\n• Small purchase (car related expenses, insurance for home, contents and vehicle)\n• Multiple loan purposes OK\n\n*Some loan reasons are capped - see lend amounts tab\n\n\nUnacceptable loan purposes:\n• General spending (no specified purpose)\n• Gambling\n• Investment/s\n• Outstanding generic bills (including telco and utilities)\n• Outstanding Centrelink debt\n• Outstanding tax bills (Including HECS/HELP debts)\n• Outstanding legal bills\n• Outstanding small amount credit contracts and BNPL arrangements',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            unsecured: {
              label: '6 - 60 months',
              summary: '6 - 60 months',
            },
            secured: {
              label: '12 - 84 months',
              summary: '12 - 84 months',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary: '120%',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'As long as under 120% LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Alex Bank only do single applications. Where the client is partnered, most recent partner payslip/Centrelink Income Statement/Income is needed to confirm income. If joint bank statements, and partner can be evidenced, will be accepted.',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Up to 2 maximum evident on Bank statements - will not consolidate pay day lends\n\nFor servicing, there will be a 35% loading buffer added to payday loan repayments.',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Up to 2 maximum evident on Bank statements - will not consolidate pay day lends\n\nFor servicing, there will be a 35% loading buffer added to payday loan repayments.',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Will not consolidate, but will accept clients with maximum 2 active payday lends.\n\nFor servicing, there will be a 35% loading buffer added to payday loan repayments.',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly, fortnightly, monthly repayments',
            },
            secured: {
              label: 'Weekly/Fortnightly/Monthly',
              summary: null,
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'No',
              summary: 'Not accepted currently - Dealership sales only',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'No',
              summary: 'Not acceptable',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Yes',
              summary: 'No postcode restrictions',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Accounts always kept up to date - acceptable for lending\n< = 3 dishonours or overdraws within the last 3mths across all accounts - Can consider for lending provided all made up to date within quick fashion and supported by a suitable explanation \n> 3 dishonours or overdraws within the last 3 months across all lending',
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Motor Vehicles Only',
              summary:
                'Cannot have been written off, must be currently not stolen, no financial interest. Vehicle must be registered.\nIf new/Demo - must be less than 12mths old less than 5000kms, otherwise classed as used \n\nUnacceptable security types:\nVans\nTrucks\nBuses\nMotorbikes',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Broker to upload Tax Invoice to portal\n\nFinal approval and contract will be subject to the vehicle meeting all policy requirements. Once checked, contracts are sent to the client to sign electronically.\n\nOnce contract has been signed, broker to upload Certifricate of Currency - once checked, funds are disbursed to the dealership.',
            },
            unsecured: {
              label: 'See More',
              summary:
                'Settlement will occur once client has signed loan documents. \nFunds are disbursed within 1-48 hours directly to the client - even if for a debt consolidation. No payout letters required etc',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Centrelink\n DSP, Single Parent, Family A&B, Carers allowance\nUp to 20% of total income allowable\n\nWill not accept Jobseeker or Aus Study\n\nWorkcover\nAccepted where there are no medical checks required, and will be paid over the life of the loan\n\nRental Income\nWill use 80% of rental income, consistent over 90 days bank statements\nCan accept a lettor of offer or appraisal if investment property is currently being built\n\nChild Support\n100% of child support acceptable, must be consistent payements showing in bank statements (Private or CSA)\n\nSuperannuation/Private Pension\nNot acceptable',
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Centrelink\n DSP, Single Parent, Family A&B, Carers allowance\nUp to 20% of total income allowable\n\nWill not accept Jobseeker or Aus Study\n\nWorkcover\nAccepted where there are no medical checks required, and will be paid over the life of the loan\n\nRental Income\nWill use 80% of rental income, consistent over 90 days bank statements\nCan accept a letter of offer or appraisal if investment property is currently being built\n\nChild Support\n100% of child support acceptable, must be consistent payements showing in bank statements (Private or CSA)\n\nSuperannuation/Private Pension\nNot acceptable',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'See More',
              summary:
                'All applications will need:\n\n• Drivers License or Passport\n• 3 months illion bank statements\n• Equifax Credit report\n • Client and broker will be sent a biometrics link at submission to be completed',
            },
            unsecured: {
              label: 'See More',
              summary:
                'Required on submission:\n • Drivers License or Valid Passport \n• 90 days illion bank statements \n• Equifax Credit Report \n\nCertified ID not required - client will need to complete Green ID. If they fail, they will need to provide Medicare Card',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: 'Based on Credit Score',
              summary: 'No tiering, client is only assessed on credit score',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            unsecured: {
              label: 'No',
              summary: 'Must be an Australian citizen or Permanent resident',
            },
            secured: {
              label: 'No',
              summary: 'Must be Aus Citizen or Permanant resident',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'brokersupport@alex.bank',
          phone: '132539',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'Hello@alex.bank',
          phone: null,
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'Peter Gibson',
            type: 'Individual',
            email: 'peter.gibson@alex.bank',
            phone: '0459831680',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Peter Gibson',
            type: 'Individual',
            email: 'peter.gibson@alex.bank',
            phone: '0459831680',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Andrew Peng',
            type: 'Individual',
            email: 'andrew.peng@alex.bank',
            phone: '0448393074',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Andrew Peng',
            type: 'Individual',
            email: 'andrew.peng@alex.bank',
            phone: '0448393074',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Andrew Peng',
            type: 'Individual',
            email: 'andrew.peng@alex.bank',
            phone: '0448393074',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Andrew Peng',
            type: 'Individual',
            email: 'andrew.peng@alex.bank',
            phone: '0448393074',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Oyishi Haque',
            type: 'Individual',
            email: 'oyishi.haque@alex.bank',
            phone: '0488536362',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Oyishi Haque',
            type: 'Individual',
            email: 'oyishi.haque@alex.bank',
            phone: '0488536362',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'AMMF',
    logo: 'lender-logo-ammf',
    categories: ['prime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '120255085777',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary:
                'Must have been operating in the same business for a minimum of 1 consecutive year\n\nAny recognised Australian entity i.e. Proprietary Limited Company, Partnership etc.\n\nMust hold an active ABN\n\nGST registration required for Company applicants',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motorcycles - Up to 15yrs End of Term \nBoats - Up to 30yrs End of Term \nGolf carts (Petrol) maximum term is 3 years\nGolf carts (Electric) maximum term is 2 years\n\nThe above are guidelines and subject to credit approval.',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Motorbikes\nMotorcycles (on-road and off-road)\nScooters \nATV’s \nSSV\nTrailers\nE-Bikes\n\nBoats\nBoats\nTrailers\nOutboard and Inboard Engines\nPersonal Watercraft (PWC)\n\nOther\nGolf Carts \nGenerators\nPower Equipment\n\nInboard Engines: Security must be taken over the existing Hull and Trailer (if applicable)',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloon payments are not accepted for Low-Doc applications. \n\nFor all other applications: \n\nMotorbikes:\n24 Months - 45%\n36 Months - 40%\n48 Months - 35%\n60 Months - 25% \n\nNew Marine assets:\n24 Months - 50%\n36 Months - 45%\n48 Months - 40%\n60 Months - 35% \n\nUsed Marine assets: \n24 Months - 40%\n36 Months - 35%\n48 Months - 30%\n60 Months - 25%',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Considered',
              summary:
                'Yes, AMMF will consider previously Bankrupt (including Part 9 Bankruptcy) applicants, dependant on rest of profile.\n\nA 50% deposit would be required.',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: 'AMMF Wont fund beauty Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary: 'Interested Party to be listed as:\n\n"AMMF" \nor \n"Australian Motorcycle and Marine Finance"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'No hard rule on the applicants credit score but a clear credit file',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Contact BDM',
              summary:
                'Paid non-financial defaults may be considered, dependant on rest of profile.\n\nUnlikely to lend if unpaid defaults, or financial defaults. \n\nBest to discuss with BDM prior to submission.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary:
                'No minimum deposit requirements for a full-doc application.\n\nFor a low-doc applicaiton, 25% deposit needed if not a property owner.',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Companies, Trusts with Company Trustee\nAccountant prepared Financial Statements (incorporating Profit & Loss Statement and Balance sheet)\nCompany Business Tax Return \nCompany Notice of Assessment \nDraft or Management Accounts for current financial year\n\nSole Traders require:\nMost recent notice of assessment (NOA) or Tax Return within 18 months\nor \nLetter from a qualified external accountant as evidence of personal\nincome (letter must be signed and printed on the accountant’s letterhead)',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documents are required as part of AMMF no-doc policy',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: 'Coming Soon',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: 'AMMF wont fund exotic vehicles',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: "AMMF won't fund Grey Imports",
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'Minimum 2',
              summary: 'Minimum 2 directors to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $1,500 \nMax: NO LIMIT',
              summary:
                'No Max Lend on Full Doc applicaitons, dependant on strength of application and financials.\n\nLow-doc - $50,000\nFirst Time Borrowers: $25,000',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary:
                "All Assets\r\nMinimum 24 Months \r\nMaximum 60 Months \r\n\r\nPersonal Watercraft's and Marine Packages over $35,000 (for asset backed clients)\r\nMinimum 24 Months \r\nMaximum 84 Months",
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc',
              summary:
                'AMMF offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Low-Doc checklist of Nodifi knowledge for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '110%',
              summary: 'Max LVR on commercial is 110%',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will accept a boat, motor, and trailer all in one loan.',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont provide a commercial loan to a PAYG client',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: 'AMMF wont fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Only available for Boats, and Boat, Trailer, Motor packages.\n\nThe following documents are required from the seller:\nLicence\nRegistration - for all registrable assets included (boat and  trailer)\nPrivate sale invoice (AMMF have their own template which must be used)\nProof of bank account where funds will be transferred to\nPayout letter (if asset under finance)\nAsset Inspection (see below)\n\n\nAcceptable Asset Inspectors:\nVeriMoto\nRedbook\nRAC Inspections\nSlipstream Marine\nQLD Boat Inspections\nHi Tech Marine',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Internal Only',
              summary: "Will look at internal refinances only, won't refinance loans funded by another lender.",
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Not accepted',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'No',
              summary:
                'No Restricted sectors, everything considered on a case by case basis.\n\nContact BDM for clarity if concerns.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'No',
              summary: 'AMMF does not allow the asset to be brought back',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "AMMF won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'Business must have been running for at least a year prior to application',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund bikes and scooters used by delivery drivers as long as they are properly insured.',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Yes\nSkilled Independant Visa (Subclass 189)\nSkilled Nominated Visa (Subclass 190)\nApplicant on a Regional Sponsored Migration Scheme Visa (Subclass 187)\nEmployer Nomination Scheme (186/887)\nPartner Visa (Subclass 820/801) \nSkilled Regional (Provisional) (Visa 489)\nApplicant on a subclass 482 Visa (formally 457)\nProtection Visa (Subclass 866)\n\nLoan term must be finished at least 6mths prior to expiry of visa term\nTotal Max LVR is 75%- of the asset price \nApplicant must have been working a minimum of 6mths fulltime (not part time or casual)',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'See More',
              summary: 'AMMF will fund true warranty insurance only if added o the end of extended warranty',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motorcycles - Up to 15yrs End of Term \nBoats - Up to 30yrs End of Term \nGolf carts (Petrol) maximum term is 3 years\nGolf carts (Electric) maximum term is 2 years\n\nThe above are guidelines and subject to credit approval.',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'See Below',
              summary:
                'AMMF accepts first time borrowers based on the below criteria:\n\n• Applicants <20 years of age at time of application\n\n• LVR must not exceed 110%\n\n• Maximum NAF $25,000\n\n• Minimum 10% deposit required (based on the asset price)',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Boats\nMotorbikes\nJetskis\nATVs\nSSV\nTrailers\nGolf cart\nGenerators\nE-Bikes',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons are available on a 24-60 month loan terms. \n\nMotorcycle:\n24 Month term - 45% max balloon\n36 Month term - 40% max balloon\n48 Month term - 35% max balloon \n      60 Month term - 25% max balloon       \n              \n Marine:\n24 Month term - 50% max balloon\n36 Month term - 45% max balloon\n48 Month term - 40% max balloon \n 60 Month term - 35% max balloon   \n                            \n Used Marine:\n24 Month term - 45% max balloon\n36 Month term - 35% max balloon\n48 Month term - 30% max balloon \n60 Month term - 25% max balloon',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Minimum 3 months bank statements will be requested by lender if declared living  expenses are unrealistically low\n\nApplicant must have clean banking conduct',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Day 1 Discharged  \n50% deposit required \nWill not check Bankruptcy register',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary: 'Interested Party to be listed as:\n\n"AMMF" \nor \n"Australian Motorcycle and Marine Finance"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Yes',
              summary: 'All Court actions must be paid - see Paid Defaults',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Not Excessive',
              summary: 'Will require reasons if enquiries are excessive',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 400',
              summary:
                'Applicants Credit score will affect tiering:\n\nPrime Plus 750+\r\n\r\nPrime 650-749\r\n\r\nStandard 550-649',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Only',
              summary: 'Paid Defaults ONLY\n\nCase by case with 20% deposit (unless asset backed then no deposit)',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Client must have licence matching the asset they are purchasing',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'AMMF charge $300 for early termination, which reduces evenly per month to nil at the end of the loan term.\n\nPlus\n\n$50 admin fee',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'AMMF does not offer Electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time:  \nMinimum 1 Month (probation conditions apply)\n\nPart time: \nMinimum 1 Month \nApplicant must be working at least 20 hours per week\n\nCasual: \nMinimum 6 Months\nApplicant must be working at least 20 hours per week\n\nSelf Employed:\nABN Active for min 12mths',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'AMMF accepts first time borrowers based on the below criteria:\n\nApplicants <20 years of age at time of application\n\nLVR must not exceed 110%\n\nMaximum NAF $25,000\n\nMinimum 10% deposit required (based on the asset price)',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$1,500 - No limit',
              summary:
                '$1,500 - No Limit\n\nCan finance accessories up to 10% of the assets value\n\nCan finance bolt-ons',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24 - 84mths',
              summary:
                "All Assets\nMinimum 24 Months \nMaximum 60 Months \n\nPersonal Watercraft's and Marine Packages over $35,000 (for asset backed clients)\nMinimum 24 Months \nMaximum 84 Months",
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '110%',
              summary: 'Maximum LTV of 110% of Retail value',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Must fit within LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Spouse must be working full/part time min 20hrs per week\n\nx2 most recent and consecutive payslips required on submission',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Considered on a Case by case basis, will consider with good reason. \n\nIf bank statements shows a reliance on pay advance, will likely be a knockout.',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes, with explanation',
              summary: 'No automatic knockout \nApplicant will need to provide full explanation',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: '4.33',
              summary: '4.33',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'F / M',
              summary: 'Fortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Verimoto\nRedbook\nAny surveyor and authorised boat mechanics',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Considered on a case by case basis',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Urban',
              summary: 'Will only consider applicants in Metro/Urban areas',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Overnight Transfer',
              summary:
                'Settlement Funds Transfer:\nOvernight Transfer\n\nRequired Before Loan Documents:\nTax Invoice from Dealership - please provide the dealership contact details\n\nNext of Kin – Name, Number, Relationship and Address\n\nProof of address if not noted correctly on drivers licence\n\nProof of Bank for Direct Debit account\n\nRequired at Settlement: \nAll documents signed and returned.\n\nClear and readable Selfie holding ID \n\nCertificate of Currency for Comprehensive Insurance listing AMMF as the financier \n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealerships contact details so we can arrange to begin the final stages\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Overtime/allowances (acceptable where consistently earnt)\nRental Income - Can use 80%\nWorkers Compensation - Can use 80% and term cannot exceed period of insurance agreement \n\nAcceptable Goverment Income Types (80%)\n\n• Pensions\n• Family Tax Benefit A & B\n• Carers Allowance\n• Energy Allowance \n• Defence Force Pensions\n• Apprenticeship Subsidy\n• Disability Allowance \n\nUnacceptable Income Types:\n\n• Maternity Leave where paid from employer or centrelink\n• Child Support\n• Board or any source of non-declared taxable income\n• Newstart\n• Cash in Hand',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips\nSelf Employed: Most recent NOA or Tax return within 18mths OR letter from accountant - must be signed and on accountant letterhead. Accountant reference may be completed\nRental Income: last 3 months rental statements OR end of year rental ledger OR bank statement for last 3 months confirming rent credits\nCentrelink: Most recent Centrelink Income Statement & current 3 months bank statements\n\nMinimum 3 months bank statements will be requested by lender if declared living  expenses are unrealistically low\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nMust be working full/part time min 20hrs per week\nx2 most recent and consecutive payslips',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '4 Tiers',
              summary: 'Prime Plus\n\nPrime\n\nStandard \n\nLimited',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Applicant can only upgrade 1 Tier\n\nRequires 20% deposit or Good Credit Reference\n\nProof required upfront. \nWill not be accepted after submission',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Skilled Visa Only',
              summary:
                'Yes\nSkilled Independant Visa (Subclass 189)\nSkilled Nominated Visa (Subclass 190)\nApplicant on a Regional Sponsored Migration Scheme Visa (Subclass 187)\nEmployer Nomination Scheme (186/887)\nPartner Visa (Subclass 820/801) \nSkilled Regional (Provisional) (Visa 489)\nApplicant on a subclass 482 Visa (formally 457)\nProtection Visa (Subclass 866)\n\nLoan term must be finished at least 6mths prior to expiry of visa term\nTotal Max LVR is 75%- of the asset price \nApplicant must have been working a minimum of 6mths fulltime (not part time or casual)',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'credit@ammf.com.au',
          phone: '1300263123',
          position: null,
        },
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'settlements@ammf.com.au',
          phone: '1300263123',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'customerservice@ammf.com.au',
          phone: '1300263123',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Marty Bear',
            type: 'Individual',
            email: 'marty.bear@ammf.com.au',
            phone: '0400 506 533',
            position: 'National Sales Manager',
          },
          {
            name: 'Max Farris',
            type: 'Individual',
            email: 'max.farris@ammf.com.au',
            phone: '0447 570 020',
            position: 'Broker Liaison Officer',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Taylor Feltham',
            type: 'Individual',
            email: 'taylor.feltham@ammf.com.au',
            phone: '0437 364 291',
            position: 'Broker Support Officer',
          },
        ],
        'New South Wales': [
          {
            name: 'Taylor Feltham',
            type: 'Individual',
            email: 'taylor.feltham@ammf.com.au',
            phone: '0437 364 291',
            position: 'Broker Support Officer',
          },
        ],
        'Northern Territory': [
          {
            name: 'Taylor Feltham',
            type: 'Individual',
            email: 'taylor.feltham@ammf.com.au',
            phone: '0437 364 291',
            position: 'Broker Support Officer',
          },
        ],
        Queensland: [
          {
            name: 'Richard Mulholland',
            type: 'Individual',
            email: 'richard.mulholland@ammf.com.au',
            phone: '0439 457 853',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Mendish Sekhon',
            type: 'Individual',
            email: 'mendish.sekhon@ammf.com.au',
            phone: '0447 793 480',
            position: 'BDM ',
          },
        ],
        'Western Australia': [
          {
            name: 'Mendish Sekhon',
            type: 'Individual',
            email: 'mendish.sekhon@ammf.com.au',
            phone: '0447 793 480',
            position: 'BDM ',
          },
        ],
        Victoria: [
          {
            name: 'Laurence Cutajar',
            type: 'Individual',
            email: 'laurence.cutajar@ammf.com.au',
            phone: '0428 961 350',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Laurence Cutajar',
            type: 'Individual',
            email: 'laurence.cutajar@ammf.com.au',
            phone: '0428 961 350',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'ANGLE',
    logo: 'lender-logo-angle',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '120255076230',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Prime Product\nMinimum 2 years ABN and 1 year GST\n\nStartup product\nIf ABN is under 2 years, must be in business for at least 3 months, and will qualify for a highr rate than the prime product\n\nIf ABN is over 2 years, and GST is under 1 year, then the rate will be in line with the Startup product',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles: \nMaximum 20 years old at  End Of Term\n\nPrimary Assets: \nMaximum 20 years old at End Of Term\n\nSecondary and Tertiary\nMax 5 years old at START of term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Primary Assets Include\n- Motor vehicles – up to 4.5T - max\npurchase price $250K\n- Grey Imports (Licensed dealership only)\n- Material handling/ forklifts\n- Access equipment (boom / scissor lifts)\n- Commercial Vehicles / Rigid Trucks\n- Buses/coach up to 25 seats\n- Trailers , Caravans\n- Agricultural machinery and equipment\n- Yellow Goods – wheels or tracked\n- Wheeled construction and earth moving\nequipment (non-mining)\n\n\nSecondary Assets Include\n- Medical/ dental/ laboratory equipment\n- Non wheeled construction\n- Attachments (non fixed) -earthmoving,\nagricultural etc.\n- Plant services (compressors and\ngenerators)\n- Printing and packing equipment\n- Lathes\n- Concrete cutters\n- Forestry machinery and equipment\n- Engineering / toolmaking equipment\n- Woodworking and metalworking\nequipment\n- Mechanical workshop equipment\n- Food manufacturing equipment\n- Bakery plant & equipment (non fixed)\n- Civil Construction equipment\n- Road making equipment\n\nTertiary Assets Include (must be movable and have a serial number)\n- Business telephone systems\n- Fitness equipment (new)\n- POS systems\n- AV and video conferencing\n- IT equipment (hardware only)\n- Solar & Renewable energy\n(premises must be owned)\n- Portable buildings\n- Shipping containers\n- Catering and hospitality\nequipment\n- Telephones & PABX systems\n- Vending machines\n- GPS systems (must be free\nstanding - not attached)\n- LED lighting\n- Beauty Equipment',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for the following products and loan terms:\n\nChattel Mortgage \n36 months = 40%\n48 months = 40%\n60 months - 30%',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged Bankruptcy',
              summary: 'Bankruptcy must be discharged for 3 years (including part IX)',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Yes, Angle can accept Beauty Equipment under Tertiary asset, and needs to be brand new',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Angle Finance',
              summary: 'Interested Party to be listed as:\n\n"Angle Finance"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary:
                'Credit score determines total exposure:\n\nMinimum 500 for up to $150,000\nMinimum 550 for $150k - $250k\nMinimum 650 for over $250k',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Equifax Veda 1.1 score',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary: 'No financial defaults on file\n\nPaid Telco and Utility considered up to $2500',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Sometimes',
              summary: 'Minimum 20% deposit required for:\n\n Non-property owners  \nABN held for  less than 2 years',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'ID\nPrivacy\nRates notice within last 6 months\n\nFInancial Documents:\nIf not a low-doc application, then:\n Last 2 years financials\n\nOR\n\n6 months business bank statements can be used in leiu of financials',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No Doc application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Principal balance outstanding \n+ \nInterest remaining discounted by 70% \n+ \n$250 admin fee',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: 'Grey Imports are not acceptable assets',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See more',
              summary:
                'If 2x directors, need both to guarantee. \nIf 3 or more directors, 2x directors can guarantee as long as they have a combined shareholding of 50%',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $10,000\nMax: $2,000,000',
              summary:
                "Primary and Secondary\nLow Doc - $250,000\nFull Doc - Up to $2,000,000\n\nMotor Vehicles\nLow Doc - $150,000\nFull Doc - Up to $2,000,000\n\nMV's over $100k require a credit reference or a 12-month mortgage statement.\n\n\nTertiary\nLow Doc - $100,000\nFull Doc - Up to $2,000,000\n* Hospitality & office\nequipment max $50K low doc\n\n\nCredit score determines total acceptable exposure: \n• 500 = <$150,000 \n• 550 = <$250,000 \n• 650 >$250,000",
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 36 Months\nMax: 60 Months',
              summary: 'Only accept 36, 48 and 60 month terms',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc',
              summary:
                'Angle offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Angle matrix PDF located in the Angle Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary: 'Property backed (in individual name) – 120%\n\n Non-property backed – 100%',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Multiple assets on one loan accepted, must be from the same type of supplier, eg, can't have a dealer sale and a private sale on the same contract.",
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Angle only provide funding to ABN holders',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: 'Angle wont fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Vehicle must be VERIMOTO of OLASIO verified \n\nAll private sale applications where deposit is being paid, Angle require proof of deposit as approval condition',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Mid Term Refinance\nRequirements are:\n\nIf mid term refinance, needs to be running for minimum 12 months\n\nRefinance of the payout amount only (no negative equity)\n\nAll refinances are full doc – 6 Bank statements and commitment schedule are required\n\nNew/proposed refinance repayment amount must be a maximum of 90% of existing repayment\n\nBalloon Refinance \nLOW DOC PRODUCT\n\nTO QUALIFY:\nMV or primary assets only.\nCopy of repayment statement (last 12 months) confirming good account conduct.\nAccount being replaced must be in final 12 months.\nRefer to the Angle rate sheet for additional product details.\nRegards',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'People moving (eg. taxi, uber)\nPrime Movers\nMassage therapy\nGaming and gambling\nManufacturer or handling of firearms and hazardous materials \nDry hire\nMotorbikes',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'No',
              summary: "Angle don't do Sale & Buybacks.",
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Applicant is able to use Spousal Property Ownership to assist with qualification under low-doc, or mitigate having to put in a deposit.\n\nWe will need proof of their relationship (eg. Marriage certificate, joint medicare, joint bankstatement) and rates notice within 90 days from the spouse or land title search',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                '0-2 year ABN’s must be in business for minimum 3 months\n Have 2 years industry experience \nRequires 20% deposit',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'No Temp Visas accepted, funding to PR/Citizen Only',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: 'Warranties are not able to be included',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'info@anglefinance.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'credit@anglefinance.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Broker Assistance',
          type: 'Broker Support',
          email: 'conciergesupport@anglefinance.com.au',
          phone: '1300 907 812',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'enquiries@anglefinance.com.au',
          phone: '1300586936',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Narelle Bruni',
            type: 'Individual',
            email: 'Narelle.Bruni@anglefinance.com.au',
            phone: '0492 279 976',
            position: 'Senior BDM',
          },
          {
            name: 'Pauline Montano',
            type: 'Individual',
            email: 'pauline.montano@anglefinance.com.au',
            phone: '0414373906',
            position: 'Senior BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Narelle Bruni',
            type: 'Individual',
            email: 'Narelle.Bruni@anglefinance.com.au',
            phone: '0492 279 976',
            position: 'Senior BDM',
          },
          {
            name: 'Pauline Montano',
            type: 'Individual',
            email: 'pauline.montano@anglefinance.com.au',
            phone: '0414373906',
            position: 'Senior BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Narelle Bruni',
            type: 'Individual',
            email: 'Narelle.Bruni@anglefinance.com.au',
            phone: '0492 279 976',
            position: 'Senior BDM',
          },
          {
            name: 'Pauline Montano',
            type: 'Individual',
            email: 'pauline.montano@anglefinance.com.au',
            phone: '0414373906',
            position: 'Senior BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Narelle Bruni',
            type: 'Individual',
            email: 'Narelle.Bruni@anglefinance.com.au',
            phone: '0492 279 976',
            position: 'Senior BDM',
          },
          {
            name: 'Pauline Montano',
            type: 'Individual',
            email: 'pauline.montano@anglefinance.com.au',
            phone: '0414373906',
            position: 'Senior BDM',
          },
        ],
        Queensland: [
          {
            name: 'David Clarke',
            type: 'Individual',
            email: 'David.Clark@anglefinance.com.au',
            phone: '0474 902 783',
            position: 'BDM',
          },
          {
            name: 'Jaden Husin',
            type: 'Individual',
            email: 'jaden.husin@anglefinance.com.au',
            phone: '0410909776',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Bonita Camden',
            type: 'Individual',
            email: 'bonita.camden@anglefinance.com.au',
            phone: '0466329368',
            position: 'Senior BDM',
          },
          {
            name: 'Jacob Byrne',
            type: 'Individual',
            email: 'jacob.byrne@anglefinance.com.au',
            phone: '0419163194',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'ANZ',
    logo: 'lender-logo-anz',
    categories: ['prime', 'classification', 'industry'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Facility', 'Secured'],
    'box-folder-id': '120254873253',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Minimum ABN registration requirements are based on applicants industry\n\n\n\nMotor Vehicle Start Up:\nABN/ACN from 1 day, with industry continuity\n\nMotor Vehicle Standard:\nABN/ACN 1 year\n\nTrucks, Trailers, Earthmoving, Etc.\nABN/ACN 1 year',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles: \nMaximum 12 years old at End of Term\nMaximum 17 years in TAS \n\nTrucks, Trailers, etc:\nMaximum 8 Years old at End of Term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Motor vehicles\nTrucks\nTrailers\nYellow Goods\nAgricultural Equipment\nIndustrial plant and Equipment\nCaravans\nMotorbikes\nBoats (the purpose of funding the boat must fit under a commercial facility, where the boat itself is not generating the income to repay the debt)\n\n\nIf asset category not listed above, check with BDM.',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for the following products and loan terms:\n\nMotor Vehicle aged  New to 3 years:\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 40%\n60 months - 30%\n>60 months = 0%\n\nMotor Vehicle aged 3 to 7 years:\n12 months = 50%\n24 months = 40%\n36 months = 30%\n48 months = 15%\n60+months - 0%\n\nExotic Cars:\n30% MAX\n\nLuxury Cars: New & Demo Only\nSame as motor vehicle policy\n\nCalculated on the Retail value',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged Bankruptcy',
              summary: 'Bankruptcy must be discharged for 12 months',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider case by case basis, based on strength of the appolication.',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'ANZ',
              summary: 'Interested Party to be listed as:\n\n"ANZ"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'Policy does not show any credit checking requirements.\n\nContact BDM to discuss if there are any concerns',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary:
                'No financial defaults\n\nSmall paid telco or utility (under $500) on strong profiles\n\n Paid financial defaults may be considered for loans under 30k, asset backed or referenced credit, with a 35% deposit, and LTV <90%\n\nCase-by-case scenario - best to workshop applications with a default with BDM first',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary: 'May be requested by assessor based on strength of overall application, and asset age/ltv.',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Company Tax Returns\nCompany Profit and Loss\nBAS Statements\nATO Portals\nIndividual tax returns & NOA (If sole-trader)',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Last 12 months sales, depreciation, and net profit figures need to be self-declared. The deal needs to be able to service based on the net profit figure declared. \n\nMost recent BAS needs to provided, and needs to confirm the sales figure declared. Eg, if the sales figure declared for last 12 months is $1 million, then the BAS needs to be for around $250k. \n\nLast 12 months ATO portal also needs to be provided. This needs to show tax gets paid on time, with no overdue amounts or interest charges.',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'No Guide',
              summary: 'No set policy for early payout fees.\nContact BDM to discuss.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: 'Grey Imports are not acceptable assets',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors must provide guarantees',
            },
          },
        },
        'interest-only-repayments': {
          'applicant-type': 'Commercial',
          name: 'Interest Only Repayments',
          data: {
            facility: {
              label: 'Yes - up to 3 years',
              summary: null,
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $7,500\nMax: No limit',
              summary: 'No Maximum Lend amount for Full Doc Applications',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan Term',
          data: {
            facility: {
              label: 'Up to 10 Years',
              summary: 'GSA Secured: 5 - 7 years\nProperty Secured: Up to 10 years',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary: 'Minimum 12 Months \nMaximum 84 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low-Doc/Self-Dec',
              summary:
                'ANZ offer a Streamlined product which is a mix of Low-Doc and Self Declaration.\n\nFinancial figures need to be disclosed to show servicing, as well as providing most recent BAS statement, and 12 months ATO portal.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '140%',
              summary:
                'Maximum 140% LTV in most instances\nTrade Value only for Used Assets\n New Assets will be Retail value \n\nStart Up Policy:\nIf applicant is not asset backed, LTV must be under 100%',
            },
          },
        },
        'lvr-practice-goodwill': {
          'applicant-type': 'Commercial',
          name: 'LVR - Practice Goodwill',
          data: {
            facility: {
              label: 'EBITDAO or Recurring Revenue',
              summary: 'EBITDAO - Up to 2.5 - 3 times OR\n50% of Gross Fee Income\nLVR up to 70% of above valuation',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Motor Vehicles: Only 1 per loan\n\nAll othr assets: Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'ANZ only provide funding to ABN holders',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'ANZ will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'ANZ Requires: \n\nCurrent registratioin papers\nPrivate sale invoice\nVehicle inspection\n Sellers Drivers License\nSellers Account details\nCompany information',
            },
          },
        },
        'purpose-business-growth': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Cash Flow\nGrowth Funding\nTech Investment\nCaptial Expenditure',
            },
          },
        },
        'purpose-business-growth-capex': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth / Capex',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Equipment Finance',
            },
          },
        },
        'purpose-debt-consolidation-or-restructuring': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Debt Consolidation &/or Restructuring',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Director Loans',
            },
          },
        },
        'purpose-investment-equity-release': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Investment Equity Release',
          data: {
            facility: {
              label: 'Yes',
              summary: null,
            },
          },
        },
        'purpose-mergers-acquisition': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Mergers & Acquisition',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition\nPractice Merger\nRent Roll Acquisition',
            },
          },
        },
        'purpose-purchase-owner-occupied-property': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchase owner occupied property',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Purchase/convert owner occupied pharmacy premises',
            },
          },
        },
        'purpose-purchasing-existing-medical-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing existing Medical Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-purchasing-existing-pharmacy': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing Existing Pharmacy',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-setting-up-new-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Setting up New Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'New Business Establishment',
            },
          },
        },
        'purpose-succession-planning': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Succession Planning',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Employee Buy In\nPartner Exit\nShareholder Restructure',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Existing clients only',
              summary:
                'Will also look at Mid Term Refinancing for the right client\n\nDiscuss with BDM before submission',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'Contact BDM to discuss application to purchase a repairable write-off before submission',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Wont consider Ride Share\n\nAll other industries considered, depending on overall strength of applicaiton. If unsure, please dicuss deal with BDM prior to submission.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Yes - MUST be within 30 days of Invoice from Dealer\r\n\r\nYellow Goods - Can extend out to 90 days with Full Financials',
            },
          },
        },
        'security-corporate-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Corporate Guarantees',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to group corporate structure',
            },
          },
        },
        'security-directors-personal-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Directors Personal Guarantees',
          data: {
            facility: {
              label: 'Joint & Several',
              summary: null,
            },
          },
        },
        'security-fixed-charge-over-equipment': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Fixed Charge over Equipment',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-freehold-property-commercial': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Commercial',
          data: {
            facility: {
              label: 'LVR up to 80%',
              summary: null,
            },
          },
        },
        'security-freehold-property-residential': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Residential',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-gsa': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - GSA',
          data: {
            facility: {
              label: 'Fixed & Floating Charge',
              summary: null,
            },
          },
        },
        'security-key-person-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Key Person Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'security-keyman-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Keyman Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "ANZ won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'ANZ will consider startup ABNs for certain customers.\n\nPlease call your BDM to discuss the scenario.',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'See More',
              summary:
                'ANZ will consider some temp Visas with the following conditions:\n\nCopy of passport\nCopy of acceptable Visa\nCopy of employment Contract\n\nLoan term must end 2 months prior to the visa term\n\nIf income is less than $70,000\n20% deposit\nLTV less than 100%\nMax $30,000 lend\n\n\nANZ recommends that all introducers contact their BDM to discuss temp Visa secnarios before submission.\n\n\n***Working Holiday, Tourist, Student, and Bridging Visas are not acceptable Visa types.',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: 'Warranties are not able to be included',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'broker@anz.com',
          phone: '1300385269',
          position: null,
        },
        {
          name: 'Abacus Helpdesk',
          type: 'Broker Support',
          email: 'rfapps@anz.com',
          phone: '1800069908',
          position: null,
        },
        {
          name: 'Credit and Settlments',
          type: 'Broker Support',
          email: 'autoassetfinance@anz.com',
          phone: '1300302886',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '1800519750',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Matthew Donoghue',
            type: 'Individual',
            email: 'Matt.Donoghue@anz.com',
            phone: '0466 327 995',
            position: 'State Manager',
          },
        ],
        Tasmania: [
          {
            name: 'Matthew Donoghue',
            type: 'Individual',
            email: 'Matt.Donoghue@anz.com',
            phone: '0466 327 995',
            position: 'State Manager',
          },
        ],
        'New South Wales': [
          {
            name: 'Gordon Townley',
            type: 'Individual',
            email: 'Gordon.Townley@anz.com',
            phone: '0411 132 062',
            position: 'State Manager',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Gordon Townley',
            type: 'Individual',
            email: 'Gordon.Townley@anz.com',
            phone: '0411 132 062',
            position: 'State Manager',
          },
        ],
        Queensland: [
          {
            name: 'Peta Clark',
            type: 'Individual',
            email: 'Peta.Clark@anz.com',
            phone: '0413 747 555',
            position: 'State Manager',
          },
        ],
        'Western Australia': [
          {
            name: 'Ika Ecclestone',
            type: 'Individual',
            email: 'Ika.Ecclestone@anz.com',
            phone: '0466 930 842',
            position: 'State Manager',
          },
        ],
        'South Australia': [
          {
            name: 'Ika Ecclestone',
            type: 'Individual',
            email: 'Ika.Ecclestone@anz.com',
            phone: '0466 930 842',
            position: 'State Manager',
          },
        ],
        'Northern Territory': [
          {
            name: 'Ika Ecclestone',
            type: 'Individual',
            email: 'Ika.Ecclestone@anz.com',
            phone: '0466 930 842',
            position: 'State Manager',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'AZORA',
    logo: 'lender-logo-azora',
    categories: ['subprime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '158555133679',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Streamline Loans:\nMinimum 2 year ABN registration, GST not required up to $30k, 6mths GST required $30-50k\n\nKickstart Loans:\nMinimum 6 Months ABN registration, GST not required\n\nAdverse:\nMinimum 4yrs ABN registration\nMin 12mths GST for Non-Financial defaults\nMin 24mths GST for Financial Defaults',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Streamline \n$10k -$50k\nCategory A & B - No cap\nCategory C - 10 years Maximum\n\n$50,001 - $150k\nCategory A & B - 20 years Maximum\n\nKickstart\n$10k - $50k\nCategory A & B - No Cap \n\nAdverse\n$10k - $85k\nCategory A & B - 15yrs Maximum',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Category A - Max $100k for Motor Vehicles\nCars\nVans\nUtes\nSUV's\nMotorcycles\nLight Trucks <4.5 tonnes\nHeavy Trucks >4.5 tonnes\nTrailers\nBuses\nYellow Goods\nForklifts\nScissors\nMaterial Handling\nEarth Moving\nCaravans\nMotor Homes\n\nCategory B\nEngineering\nPlant & Equipment\nManufacturing\nWoodwork\nCommercial Mowing\nMedical\n\nCategory C\nGym\nHealth & Beauty\nHospitality & Catering\nSpray Booths\nDiagnostic Equipment\n\nCategory C Assets only available under Streamlined Product",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Only on Category A an B Assets, 3 years or younger\n\nMAX Balloon is 30%',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged 2 years+',
              summary: 'Current bankrupt not accepted \nMust be discharged for 2 years and removed from credit file',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Beauty equipment accepted, but not under Startup.',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary: 'Interested Party to be listed as:\n\n"Azora Finance Pty Ltd" or "Azora Asset Finance Pty Ltd"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                "No firm policy, but applicant shouldn't have a significant amount of enquiries, particuarly payday lender enquiries\n\nContact BDM if unsure",
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Streamline (Low-Doc)\nMinimum 550\n\nKickstart (Start-Up)\nMinimum 550\n\nAdverse\nNo Minimum',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Equifax Comprehensive',
              summary: 'Equifax Comprehensive',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Adverse Product Only \nUnlimited paid and unpaid defaults, if registered within 6mths of each other \n\nNon-Financial Defaults\nMust be registered >12mths ago \n\nFinancial Defaults \nMust be registered >24mths ago \n\nAdditional Information:\n6mths bank statements required for this product \n15% deposit required for non-financial defaults\n25% deposit required for Financial defaults\n\n\nApplicants who have defaults listed more than 6 months apart will be declined.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Generally only required for clients with defaults (under Adverse Product):\n15% deposit required for non-financial defaults\n25% deposit required for Financial defaults',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Azora don't have Full-doc policy.\n\nIf a client falls under their Streamline assessment, and they have comparable credit, they qualify for Low Doc\n\nIf a customer falls under their Kick Start (Start-up) or Adverse polices, then 6 months business bank statements will be required.",
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documents required',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Early termination amount is calculated at settlement. \n\nThe termination amount is the sum of the present value calculated at the date of termination of each instalment which has not then accrued due, but which would have accrued due if the agreement had run its course, plus any instalments due at termination but not yet paid, any overdue interest and other money owing\n\nThe present value is calculated by discounting the amount owing on a monthly basis at the discount rate\nThe discount rate is the rate percent per annum being 2% less than the interest rate \nThat means if it is 15% interest, the present value is calculated at 13%',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Can finance imports if they are in Australia',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See More',
              summary: 'Anyone who owns 25% or more',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $10,000\nMax: $150,000',
              summary:
                'Minimum and Maximum lend amounts are based on application type\n\nFor Streamlined Applicants (Low Doc):\n$10,000 -  $150,000\nMax loan is capped at 30k for clients who are not registered for GST\nMax 100k for Motor Vehicles\n\nFor Kickstart Applicants (Start-Up):\n$10,000 - $50,000\nMax loan is capped at 30k for clients who are not registered for GST',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12mths\nMax: 60mths',
              summary: 'Minimum 12 months\nMaximum 60 months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low-Doc',
              summary:
                'Azora offer a No-Doc policy, meaning no financial documents are required for approval.\n\nPlease consult the Azora Matrix PDF in the Azora Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '100%',
              summary: 'Max 100% LVR',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Azora only funds to ABN holders',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Azora will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration - if Registerable asset\nOriginal proof of purchase to confirm ownership - may be requested for non registarable assets.\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if asset under finance)\n\nInspection\nDigital inspection by Redbook, Olasio, or Verimoto acceptable',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Yes, refinancing is accepted',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'Only in some states, where they can be insured correctly. \n\nContact BDM',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary: 'No set restrictions - case by case - contact BDM to discuss if unsure.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Circumstantial',
              summary: 'Yes, in some circumstances. \n\nContact BDM to discuss application',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: 'No. Clients will be classed as non asset-backed if they are not on the title.',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "For ABN's registered in between 6 - 24months\n\nFor more informaiton yuo can consult the Azora Guide located in the Azora Lender Resources folder, or call your BDM to discuss.",
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Acccepted, Azora requires 6mths bank statements for vehciles used for Taxi or Ride share',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'See Below',
              summary:
                'Currently accepting:\n100,103,115,124,132,143,151,155,176,186,187,188,189,190,200,201 ,202,203,204,457, MLTSSL 482, 487,489,491,801,820,835,856,857,858,887,888,890,891,892,893',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: "Warranties can't be included",
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'afapplications@azora.com.au',
          phone: '0288506222',
          position: null,
        },
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'afsettlements@azora.com.au',
          phone: '0288506222',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'lendingservices@azora.com.au',
          phone: '1300 889 479',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Mitchell Stanmor',
            type: 'Individual',
            email: 'mstanmore@azora.com.au',
            phone: '0450 963 590',
            position: 'Head of Partnerships',
          },
        ],
        Queensland: [
          {
            name: 'Gary Harpur',
            type: 'Individual',
            email: 'gharpur@azora.com.au',
            phone: '0407 599 765',
            position: 'State Manager',
          },
          {
            name: 'Tanya White',
            type: 'Individual',
            email: 'twhite@azora.com.au',
            phone: '02 9178 0869',
            position: 'Broker Account Manager',
          },
        ],
        'Northern Territory': [
          {
            name: 'Gary Harpur',
            type: 'Individual',
            email: 'gharpur@azora.com.au',
            phone: '0407 599 765',
            position: 'State Manager',
          },
          {
            name: 'Tanya White',
            type: 'Individual',
            email: 'twhite@azora.com.au',
            phone: '02 9178 0869',
            position: 'Broker Account Manager',
          },
        ],
        'New South Wales': [
          {
            name: 'Elizabeth Taylor',
            type: 'Individual',
            email: 'etaylor@azora.com.au',
            phone: '02 9293 6155',
            position: 'Broker Account Manager',
          },
          {
            name: 'Lindsay Cooke',
            type: 'Individual',
            email: 'lcooke@azora.com.au',
            phone: '0433626499',
            position: 'State Manager',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Elizabeth Taylor',
            type: 'Individual',
            email: 'etaylor@azora.com.au',
            phone: '02 9293 6155',
            position: 'Broker Account Manager',
          },
          {
            name: 'Lindsay Cooke',
            type: 'Individual',
            email: 'lcooke@azora.com.au',
            phone: '0433626499',
            position: 'State Manager',
          },
        ],
        Victoria: [
          {
            name: 'Rumesh Gokarella',
            type: 'Individual',
            email: 'rgokarella@azora.com.au',
            phone: '02 9293 6154',
            position: 'Broker Account Manager',
          },
          {
            name: 'Spencer Mitchell',
            type: 'Individual',
            email: 'smitchell@azora.com.au',
            phone: '0451 897 736',
            position: 'State Manager',
          },
        ],
        'South Australia': [
          {
            name: 'Rumesh Gokarella',
            type: 'Individual',
            email: 'rgokarella@azora.com.au',
            phone: '02 9293 6154',
            position: 'Broker Account Manager',
          },
          {
            name: 'Spencer Mitchell',
            type: 'Individual',
            email: 'smitchell@azora.com.au',
            phone: '0451 897 736',
            position: 'State Manager',
          },
        ],
        Tasmania: [
          {
            name: 'Rumesh Gokarella',
            type: 'Individual',
            email: 'rgokarella@azora.com.au',
            phone: '02 9293 6154',
            position: 'Broker Account Manager',
          },
          {
            name: 'Spencer Mitchell',
            type: 'Individual',
            email: 'smitchell@azora.com.au',
            phone: '0451 897 736',
            position: 'State Manager',
          },
        ],
        'Western Australia': [
          {
            name: 'Rumesh Gokarella',
            type: 'Individual',
            email: 'rgokarella@azora.com.au',
            phone: '02 9293 6154',
            position: 'Broker Account Manager',
          },
          {
            name: 'Spencer Mitchell',
            type: 'Individual',
            email: 'smitchell@azora.com.au',
            phone: '0451 897 736',
            position: 'State Manager',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'BANJO',
    logo: 'lender-logo-banjo',
    categories: [],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '204201144233',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'See more',
              summary: 'Full Doc\n>2 years ABN and GST\n\nExpress (Low Doc)\n> 1 year ABN and GST',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Primary assets\n20 years\n\nMotor Vehicles\n15 years\n\nTrailers\n25 years\n\nSecondary assets\n10 years\n\nMedical equipment\n5 years\n\nNote: Any asset age outside of the above, please contact your\nlocal Banjo specialist',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Serialised assets with unique identification numbers\n\nNo Tertiary assets are acceptable\n\nIf unsure, please contact BDM to discuss.',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Assessed on a case-by-case basis',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Must be discharged and not on credit file',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express: 4%\n\nWorking Capital Loans: 1-3%\n\nFlexi Working Capital: 1-3%\n\nSingle Pay Loans: 1-3%',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'FundIT Limited',
              summary: "Interested party to be listed as: \n'FundIT Limited'",
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Case by Case',
              summary: 'Case by Case - contact BDM to discuss prior to submission',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No set policy',
              summary: 'Contact BDM if unsure on certain types of credit enquiries',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: '550 Minimum',
              summary: 'Minimum directors Equifax score of 550 accross all loan types',
            },
            secured: {
              label: '550',
              summary:
                'Minimum 550 accross all products\n\nThis is based on the guarantors personal score.\n\nIf score is under 550 and applicant/guarantor is a property owner, then call BDM to discuss deal',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Negative Data Score',
              summary: 'Banjo use the Negative Data score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Case by Case',
              summary: 'Case by Case\nConsult BDM prior to submission',
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Generally, paid defaults accepted\n\nMaximum of $5k (related to telecommunications or utility),\nand no outstanding court actions',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Doc\nNon property owners: Deposit assessed on a case by case basis\n\nExpress (Low Doc)\nNon Property Owners: \n$20k - $150k no deposit\r\n$150k - $250k 10% deposit',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Required for Full Doc:\n• 12 months bank statements\n• Accountant prepared\nfinancials\n•Goods invoice\n\n\nMay be required on request:\n• Copy of ATO portal for last 12 months\n• BAS statement\n• Interim management accounts\n• Aged listings\n• Cashflow forecasts\n• Commitment schedule\n• Statement of position\n• Copy of certified trust deed (if applicable)\n• Payout letter (if applicable)',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Bank Statements',
              summary: '12 months buisness bank statements required for all applications.',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '20% discount on remaining fixed fee payable',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Property development, pre-farm gate agribusiness, regulated utility industries, Tattoo shops, Gambling, Pawn Shops, Adult Industries',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express: 12 Months Business Bank Statements\n\nAll other loan types:\n12 months Business Bank Statements\nLast 2 years accoutnnat prepared financials\nYTD management accounts\nATO portal\nLatest BAS\n\nSingle Pay Loans also require:\nAged Debtor and Creditor listings\nCorporate Structure\nDirector Statement of Position',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors need to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Full Doc\n$20,000 to $1,000,000\n\n\nExpress (Low Doc)\n$20,000 to $250,000',
            },
            unsecured: {
              label: '$20,000 to $1,000,000',
              summary:
                'Banjo Express: $20k to $250k\n\nWorking Capital Loans: $20k to $1 Million\n\nFlexi Working Capital: $20k to $1 Million\n\nSingle Pay Loans: $20k to $1 Million',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express:\n1.5% for 6 months\n2.25% for 12 months\n\nWorking Capital Loans:\n1.5% for 6 months\r\n2.25% for 12 months\r\n2.5% for 18 months\n2.75% for 24 months\n3.00% for 36 months\n \nFlexi Working Capital:\n2.25% for 12 months\r\n2.5% for 16 months\n\nSingle Pay Loans: \n4% for 2 - 6 months',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose',
              summary: 'Any legitimate purpose',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '2-36 months',
              summary:
                'Banjo Express:6-12 months\n\nWorking Capital Loans: 6-36 months\n\nFlexi Working Capital: 12 or 16 months\n\nSingle Pay Loans: 2 - 6 months',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '12 to 60 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Business Loans\nSingle Pay Loans',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low Doc',
              summary: '12 months of bank statements are required for the Express product',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '120% - dealer sale\n110% - private sale\n100% - sale buyback\n80% - capital raise',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: '$500,000 annual turnover',
              summary: 'Minimum $500,000 in annual turnover for all loan types',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Borrowers need to be an ABN holder',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express: Weekly or Fortnightly\n\nWorking Capital Loans: Weekly Fortnightly or Monthly\n\nFlexi Working Capital: Weekly Fortnightly or Monthly, up to 4 months interest expense only\n\nSingle Pay Loans: Weekly Fortnightly or Monthly, interest Expens only, principal paid at maturity',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expoand to See More',
              summary:
                '"Banjo Express: Nil\n\nWorking Capital Loans: Nil\n\nFlexi Working Capital: Payout Fees apply, contact BDM\n\nSingle Pay Loans: Payout Fees apply, contact BDM',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: null,
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Front and back of DL\n• Private sale invoice\n• Registration papers\n• RWC (if applicable)\n • photos of asset\n• inspection via Verimoto or formal valuation if advised',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '11.50 - 21.95%',
              summary:
                'Banjo Express: 14.50% - 21.95% annual simple rate\n\nWorking Capital Loans: 11.50% - 18.75% Annual Simple Rate\n\nFlexi Working Capital: 13.50% - 20.75% Annual Simple Rate\n\nSingle Pay Loans: 1.25% - 2.00% Monthly Simple Rate',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express: Annual Simple Rate\n \nWorking Capital Loans: Annual Simple Rate \n\nFlexi Working Capital: Annual Simple Rate\n \nSingle Pay Loans: Monthly Simple Rate',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Banjo will look at miterm and balloon refinances from other lenders',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Operating Mines\nPre-fram gate agribusiness\n\nNo Tertiary assets are acceptable.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'For assets purches within 90 days\n\nWill need to provide:\n• Original tax invoice\n• Proof of payment',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Banjo Express: Directors Guarantee\n\nWorking Capital Loans and Flexi Working Cap Loans: \nDirectors Guarantees\nLoan Terms <12 months: PPSR (GSA) for loans >$250k\nLoan Terms >12 months: PPSR (GSA) for loans >$100k\n\nSingle Pay Loans:\nDirectors Guarantees\nPPSR (GSA)\nCaveat or Registered Mortgage',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '10% of annual turnover as a guide',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'No start-up policy available',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: '2 Years',
              summary: '2 Years ABN and GST required on all loan types',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must be at least permanent resident',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Partner Enquiries',
          type: 'Broker Support',
          email: 'partners@banjoloans.com',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Service',
          type: 'Customer Support',
          email: 'info@banjoloans.com',
          phone: '1300226565',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Frances Rikard-Bell',
            type: 'Individual',
            email: 'frikardbell@banjoloans.com',
            phone: '0480 233 962',
            position: 'BDM',
          },
          {
            name: 'Andy Walker',
            type: 'Individual',
            email: 'awalker@banjoloans.com',
            phone: '0432409768',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Andy Walker',
            type: 'Individual',
            email: 'awalker@banjoloans.com',
            phone: '0432409768',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Adam Doyle',
            type: 'Individual',
            email: 'adoyle@banjoloans.com',
            phone: '0417 530 043',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Adam Doyle',
            type: 'Individual',
            email: 'adoyle@banjoloans.com',
            phone: '0417 530 043',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Jason Gatt',
            type: 'Individual',
            email: 'jgatt@banjoloans.com',
            phone: '0434 019 725',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Jason Gatt',
            type: 'Individual',
            email: 'jgatt@banjoloans.com',
            phone: '0434 019 725',
            position: 'BDM',
          },
        ],
        National: [
          {
            name: 'Nick Rogers',
            type: 'Individual',
            email: 'nrogers@banjoloans.com',
            phone: '0421 808 508',
            position: 'Head of Sales',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Bendigo Bank',
    logo: 'lender-logo-bendigobank',
    categories: ['classification', 'industry'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Facility'],
    'box-folder-id': null,
    facets: {
      commercial: {
        'interest-only-repayments': {
          'applicant-type': 'Commercial',
          name: 'Interest Only Repayments',
          data: {
            facility: {
              label: 'Yes - up to 3 years',
              summary: null,
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan Term',
          data: {
            facility: {
              label: 'Up to 10 Years',
              summary: 'GSA Secured: 5 - 7 years\nProperty Secured: Up to 10 years',
            },
          },
        },
        'lvr-practice-goodwill': {
          'applicant-type': 'Commercial',
          name: 'LVR - Practice Goodwill',
          data: {
            facility: {
              label: 'EBITDA or Recurring Revenue',
              summary: 'EBITDA - Up to 2.75 to 3.5 times OR\nRecurring revenue (pa)\nLVR up to 70% of valuation amount',
            },
          },
        },
        'purpose-business-growth': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Cash Flow\nGrowth Funding\nTech Investment\nCaptial Expenditure',
            },
          },
        },
        'purpose-debt-consolidation-or-restructuring': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Debt Consolidation &/or Restructuring',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Director Loans',
            },
          },
        },
        'purpose-investment-equity-release': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Investment Equity Release',
          data: {
            facility: {
              label: 'Individual Assessment',
              summary: null,
            },
          },
        },
        'purpose-mergers-acquisition': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Mergers & Acquisition',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition\nPractice Merger\nRent Roll Acquisition',
            },
          },
        },
        'purpose-succession-planning': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Succession Planning',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Employee Buy In\nPartner Exit\nShareholder Restructure',
            },
          },
        },
        'security-corporate-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Corporate Guarantees',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to group corporate structure',
            },
          },
        },
        'security-directors-personal-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Directors Personal Guarantees',
          data: {
            facility: {
              label: 'Joint & Several',
              summary: null,
            },
          },
        },
        'security-freehold-property-commercial': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Commercial',
          data: {
            facility: {
              label: 'LVR up to 70%',
              summary: null,
            },
          },
        },
        'security-freehold-property-residential': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Residential',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-gsa': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - GSA',
          data: {
            facility: {
              label: 'Fixed & Floating Charge',
              summary: null,
            },
          },
        },
        'security-keyman-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Keyman Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [],
      'Customer Support': [],
      Individual: [],
    },
    tags: null,
  },
  {
    name: 'BIZCAP',
    logo: 'lender-logo-bizcap',
    categories: [],
    'applicant-types': ['Commercial'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '178952724635',
    facets: {
      commercial: {
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Contact BDM',
              summary: 'Discharged bankrupts may be considered, contact BDM to discuss',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '5%',
              summary: '5% inc GST',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'No minimum',
              summary: 'No minimum',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to  more',
              summary:
                'Businesses with defaults and judgements can be accepted - call BDM to discuss more before submission',
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Excluded\n\n• Cryptocurrency\n• Ticket Brokers\n\n\nCase by Case basis\n\n• Car dealerships\n• Labour Hire\n• Finance Businesses/Providers\n• Corporate Lawyers\n• Adult Entertainment\n• Online Pharmacies\n• Not-for-Profits\n• Nutaceuticals & Drug Paraphernalia',
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                '$5,000 to $150,000\n• 6 months statements (illion only)\n\nLoans over $150,000\n•12 months bank statements\n• ATO Portal – Income Tax Account &\nIntegrated Client Account\n• Most recent tax return\n• P+L and Balance Sheet\n• Accounts Receivables & Accounts\nPayable',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 to $4,000,000',
              summary: '$5,000 to $4,000,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '2% of loan amount',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose',
              summary: 'Any Business Purpose',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '3-8 months',
              summary: '3-8 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Business Loan only',
              summary: 'Business Loan',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '$12,000 per month \n\n$30,000 for Construction or transport',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'D/W',
              summary: 'Daily\nWeekly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'If a customer pays out in the first 50% of the loan term, customer will receive heavily discounted payouts, no fees',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '1.3 to 1.46%',
              summary: '1.3 to 1.46%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Factor Rate',
              summary:
                'Factor Rate\n\nLoan Calculation\n• Loan Amount x Factor Rate\n• Daily Repayments = Total Funded amount / Term',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Unsecured up to $500,000\n\nSecurity over property for loans above $500,000',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '80% of monthly turnover as a guide',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                "6 months (unless there's great strength in cash flow, in which case shorter can be considered)\n\nMin 1 year for the following industries:\n• construction\n• commercial cleaning\n• transport",
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'info@bizcap.com.au',
          phone: '1300922223',
          position: null,
        },
      ],
      Individual: {
        'South Australia': [
          {
            name: 'Nathan Evans',
            type: 'Individual',
            email: 'nevans@bizcap.com.au',
            phone: '0438461710',
            position: 'Senior BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Nathan Evans',
            type: 'Individual',
            email: 'nevans@bizcap.com.au',
            phone: '0438461710',
            position: 'Senior BDM',
          },
        ],
        Victoria: [
          {
            name: 'Nathan Evans',
            type: 'Individual',
            email: 'nevans@bizcap.com.au',
            phone: '0438461710',
            position: 'Senior BDM',
          },
        ],
        National: [
          {
            name: 'Queenie Jiang',
            type: 'Individual',
            email: 'qjiang@bizcap.com.au',
            phone: '0485878364',
            position: 'Broker Relationship Specialist',
          },
          {
            name: 'Mouyly Taing',
            type: 'Individual',
            email: 'mtaing@bizcap.com.au',
            phone: '0489947218',
            position: 'Broker Relationship Specialist',
          },
          {
            name: 'Mendy Ash',
            type: 'Individual',
            email: 'mash@bizcap.com.au',
            phone: '0483916858',
            position: 'Senior BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Isaac Garson',
            type: 'Individual',
            email: 'igarson@bizcap.com.au',
            phone: '0420234805',
            position: 'Senior BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'BOQ Specialist',
    logo: 'lender-logo-boqspecialist',
    categories: ['classification', 'industry'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Facility'],
    'box-folder-id': null,
    facets: {
      commercial: {
        'interest-only-repayments': {
          'applicant-type': 'Commercial',
          name: 'Interest Only Repayments',
          data: {
            facility: {
              label: 'Yes',
              summary: '5 + 5 years',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan Term',
          data: {
            facility: {
              label: 'Up to 30 years',
              summary: null,
            },
          },
        },
        'lvr-practice-goodwill': {
          'applicant-type': 'Commercial',
          name: 'LVR - Practice Goodwill',
          data: {
            facility: {
              label: 'EBITDA / LVR',
              summary: null,
            },
          },
        },
        'purpose-business-growth': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Cash Flow\nGrowth Funding\nCapital Expenditure',
            },
          },
        },
        'purpose-purchase-owner-occupied-property': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchase owner occupied property',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Purchase/convert medical premises',
            },
          },
        },
        'purpose-purchasing-existing-medical-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing existing Medical Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-setting-up-new-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Setting up New Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'New Business Establishment',
            },
          },
        },
        'security-corporate-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Corporate Guarantees',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to group corporate structure',
            },
          },
        },
        'security-directors-personal-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Directors Personal Guarantees',
          data: {
            facility: {
              label: 'Joint & Several',
              summary: null,
            },
          },
        },
        'security-fixed-charge-over-equipment': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Fixed Charge over Equipment',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-freehold-property-commercial': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Commercial',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-freehold-property-residential': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Residential',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-gsa': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - GSA',
          data: {
            facility: {
              label: 'Fixed & Floating Charge',
              summary: null,
            },
          },
        },
        'security-key-person-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Key Person Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [],
      'Customer Support': [],
      Individual: [],
    },
    tags: null,
  },
  {
    name: 'CAPITAL',
    logo: 'lender-logo-capital',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '120255007886',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                "Low Doc Applications\nABN 2 years and GST Registered 1 Day + for LOW DOC - Please consult the Capital Matrix PDF located in the Capital Lender Resources folder for more information.\n\nFull Doc Applications\nGenerally, minimum 2 years ABN. However, there may be some exceptions to this depending on the applicant.\n\nIf applicant's ABN is Under 2 years old, may considered if there is business or industry continuity, or other sources of income.\nContact BDM to workshop any concerns",
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Primary and Secondary Assets:\nMaximum 15 years old at End of Term\n\nTertiary:\nNew only',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Primary (New and Used) \nCars\nTrucks\nTrailers\nTractors\nAgricultural Equipment\nMedical Equipment (Medical Practitioners Only)\nEarth moving equipment\nMaterial handling equipment\n\nSecondary (New and Used)\nIndustrial Plant equipment \nGolf Carts\nPrinting Press\nImaging Equipment\nInjection Moulding Machines\nWood working plant\nWelding Units\nTrenching\nTherapy Equipment\nRoad Maintenance\nEngineering Machines\nLaboratory Equipment\n Compressors and Generators\nDiagnostic Equipment - Motor vehicle\nGPS Units - Must be funded with primary unit - EG Excavator\nAttachments for Material handling equipment\nGuilotines\n\nTertiary (New Only) - Max 48mth term \nSolar Panels and Energy Efficient Assets\nButchers Plant\nCoffee Machines\nSurveying Equipment\nHandheld GPS Units\nPoint of sale\nPhotographic equipment including minilabs\nPallet racking (Not shelving)\nKitchen equipment including fast food cooking equipment\nMultifunction Devices, printers, photocopiers\nPhone systems\nShipping Containers\nSkip Bins\nVending Machines\nSweeping/Cleaning\nSewing machines / Embroidery Machines\nPlumbing Equipment (freestanding and / or to be funded with primary unit if fixed)\nGym equipment (Cardio and Strength only) (no free weights or ancillaries)\nComputer Hardware - software limited to 30% of package\n Audio visual (including cameras, security systems, sound recording equipment, lighting)\n\nUndesirable Tertiary Assets (may be considered with financials, based on strength of applicaiton)\nAttachments\nAir-conditioning units\nAircraft that are not involved in core business\nFitouts that are not movable fixtures\nArtworks and Antiques\nAmusement Machines\nComputer software\nCool Rooms\nContinuous and long wall mining systems\nMarine Vessels that are not involved in the core business operations\nHouse Boats\n\n Some other assets not shown here, may be considered, consult with BDM prior to submission',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Based on the ATO Guidelines. Please use the below table as a GUIDE only. \n\nAs always, with all balloons, especially on used assets, will be at the credit assessors discretion, based on the Asset/LVR, and application strength.\n\nMotor Vehicle aged up to 15 years End of Term\n12 months = 65%\n24 months = 60%\n36 months = 50%\n48 months = 40%\n60 months = 30%\n\nLight Commercial aged up to 8 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\nHeavy Commercial aged up to 8 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\nTrailers (over 4.5T) - aged up to 10 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\n\n\n\n\nAssets not listed in this table, consult BDM.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'See More',
              summary: 'Refer to BDM - will be case by case\n\nGenerally medical professionals only',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Capital Finance Australia Limited',
              summary: 'Interested Party to be listed as:\n\n"Capital Finance Australia Limited"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'Application is system scored at time of submission, no set maximum amount if credit enquiries, case by case basis',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Application is system scored at time of submission, no set minimum credit score',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'See More',
              summary:
                'No financial defaults\n\nSmall paid telco or utilities with good explanation on strong profiles may be accepted. Best to workshop with BDM prior to submission',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary:
                'Will be case by case basis, generally not needed if strong overall profile.\n\nMay be requested if tertiary or non-desirable assets',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Dependant on Transaction Size\n\nUnder $100k\nMay be eligible for No-Doc - please check the low doc matrix in the Capital Lender Resources folder for more informaiton on this.\n\nUnder $250k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\n\n\nBetween $250k - $500k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\n\nBetween $500k - $1,000,000\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing\n\nBetween $1,000,000+\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCash Flow Projections (with assumptions)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No Doc application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Early termination fee of $400. In addition, a break cost is applied, break explanation below and is also detailed  in General Terms within Loan Docs.\n\nHow are break costs calculated? \nOur break costs formula is complex. This is a simplified description.\nWe will incur a loss and you will have to pay break costs if, on the day a prepayment, the wholesale interest rate applicable for your remaining fixed rate term is less than the wholesale interest rate applicable when you began your fixed rate period. We refer to this as the ‘difference in wholesale interest rates’.\nTo calculate the amount of the break costs, we multiply the difference in wholesale interest rates with the remaining term in your fixed rate period and the average loan account balance that would have applied during that time if you had not made any prepayments. The amount is then converted to its value in today’s dollars.\nPlease contact BDM if you would like to see the formula used to calculate break costs. \n\n\nI have been provided with a break cost in the past and the amount has now changed – why is this the case? \nWholesale interest rates change daily, and the changes can be significant especially if wholesale interest rates continue to decrease. Break costs are valid for 7 calendar days from the day they are calculated.\n\nHow long is a break cost quote valid for?\nAs noted above, break cost quotes are valid for 7 calendar days from the day the break costs are calculated. If you decide to proceed with breaking your fixed loan, your request needs to be submitted and processed within the 7 calendar days for the quote to be honoured. For example, for a break cost calculated on Wednesday 23rd November, the request must be lodged and processed by close of business Tuesday 30th November.\n\nWhere can I find information on the Wholesale Interest Rates? \nThe wholesale interest rate is commercially sensitive and not displayed publicly. There is no way to predict what the wholesale interest rate will be and it changes frequently subject to market conditions. Movement in Westpac’s Variable or Fixed rates do not form part of the calculation we use to establish if a break cost is applicable.\n\nBe careful with break costs:\nBreak costs may be high - sometimes tens of thousands of dollars. Ask us for an estimate of the break costs and seek independent financial advice before you repay early or change your loan',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Case by Case',
              summary: 'For certain customers, confirm with BDM prior to submission',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Full Application only',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors must provide guarantees',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: No Limit',
              summary:
                'Dependant on Transaction Size\n\nUnder $150k\nMay be eligible for No-Doc - please check the Westpac Matrix PDF loacated in the Westpac Lender Resources folder.\n\nUnder $250k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\n\n\nBetween $250k - $500k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\n\nBetween $500k - $1,000,000\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing\n\nBetween $1,000,000+\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCash Flow Projections (with assumptions)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 24 Months\nMax: 60 Months',
              summary:
                'Primary and Secondary Assets\nMinimum 24 Months \nMaximum 60 Months\n\nTertiary Assets\nMax 48 month term',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc',
              summary:
                'Capital offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Capital Matrix PDF in the Capital Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary:
                'Policy is 120%, however, accessories can be no more than 10% of purchase price (factory or high level aftermarket options on new vehicles to maximum 10% of purchase price fitted at delivery). \n\nNo negative equity. \n\nDiscuss with BDM if outside these parameters',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will need:\nLetter from employer confirming 50% business use\nCar Allowance in payslips\nLast 2 years Individual tax returns',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Capital will fund Prime movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration - if Registerable asset\nOriginal proof of purchase to confirm ownership - may be requested for non registarable assets.\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if asset under finance)\n\nInspection\nInspection can be carried out by an accredited broker, otherwise, Redbook inspection is acceptable\n\nRedBook Remote Video Assessments (RVA) for Equipment Finance transactions\nFrom Thursday 25 May 2023, Capital will accept *RedBook RVA* as an acceptable\ninspection type within our Equipment Finance business, where the amount\nfinanced is <$150,000.',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Ballon Only',
              summary:
                'Balloon Refinances acceptable.\n\nMid-term refinances generally not accepted, unless suitable business case can be provided (ie director buy out or business purchase)',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Unnacceptable Assets\nLand or Buildings\nDomestic Furniture and Equipment\nGoods that are being attached to another asset unless the bank is recieveing 1st priority security over all of the goods\nAny items used in competitive sporting activity\nWater and Waste processing\nChemical, Petroleum, or explosives storgae units\nProcessing plant reliant on use of toxic chemical processes\nGoodwill\nStock/Inventory\nSoft Costs',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "MUST be within 30 days of Purchase\n\nWon't go outside of this  Policy, unless by a week or so.\n\nWHAT YOU NEED:\nProof of Payment\nInspection Completed (Broker can do, or Redbook)\nInvoice within 30 days\n\n**Full Documentation only",
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Need documentation to validate that they are MARRIED only. (No Defacto)',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Contact BDM',
              summary:
                "ABN's less than 2 years may be considered on a case by case basis - no set policy. Best to discuss with BDM prior to submission",
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: 'Warranties are not able to be included',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'Commercial_Settlements@capital-finance.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Supplier Verification',
          type: 'Broker Support',
          email: 'supplierverification@westpac.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Payout Requests',
          type: 'Broker Support',
          email: 'brokerpayouts@captial-finance.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Drive Online Support',
          type: 'Broker Support',
          email: 'driveonlinesupport@westpac.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Credit',
          type: 'Broker Support',
          email: null,
          phone: '1800 159 017 (Option 1)',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Service Enquiries',
          type: 'Customer Support',
          email: null,
          phone: '1300300309',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Jeff Bridges',
            type: 'Individual',
            email: 'jeffrey.bridges@capital-finance.com.au',
            phone: '0435 658 356',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Jodie Picton',
            type: 'Individual',
            email: 'jodie.picton@capital-finance.com.au',
            phone: '0466 928 118',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Hayden Lever',
            type: 'Individual',
            email: 'hayden.lever@capital-finance.com.au',
            phone: '0418 828 249',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Jeff Letson',
            type: 'Individual',
            email: 'jeffrey_letson@capital-finance.com.au',
            phone: '0434 188 325',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Sara Challen',
            type: 'Individual',
            email: 'sara.challen@capital-finance.com.au',
            phone: '0438 968 754',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Dynamoney',
    logo: 'lender-logo-dynamoney',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '107381546949',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary:
                'Low Doc - 12 months ABN and GST\nOR\n24 months ABN & 1 Months GST\n\nNo Doc:24 months ABN and GST\n\nFull Doc: 12 months ABN and GST',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'TIER 1:\nMotor Vehicles - 15yrs End of Term\n\nTIER 2:\nTrucks & Trailers - 25 yrs End of Term\nYellow Goods - 20 yrs End of Term\nMaterial Handling - 20 yrs End of Term \nBuses  - 20 yrs End of Term \nAgriculture (property owner only) - 20 years END of term\nCaravans - 15 years END of term\n\nTIER 3:\nPlant & Equipment - 15 years END of Term\nManufacturing - 15 years END of Term\nWood and Metal work Equipment - 15 years END of Term\nSolar - 7 years END of Term\nAttachments (Yellow Goods) - 7 years\n \n\nTIER 4:\nOffice, technology & tertiary - 5 years\nFit out (property owner only) - 5 years\nScaffolding - 5 years\nTemp Fencing - 5 years\nPortable Buildings - 5 years\nAir con and Refridgeration - 5 years\nDrones - 5 years\nGPS Equipment - 5 years\nSpray Booths - 5 years\nCatering Equipment (property owner only) - 5 years',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'TIER 1:\nMotor Vehicles\n\nTIER 2:\nTrucks & Trailers\nYellow Goods\nMaterial Handling\nBuses\nPrimary Agriculture\n\nTIER 3:\nPlant & Equipment\nManufacturing\nWood and Metal Work Equipment\nSolar & Clean Technology\nAttachments (Yellow Goods)\nMedical\n\n TIER 4:\nOffice Technology\nScaffolding\nTemp fencing\nPortable Buildings\nRefridgeration\nDrones\nGPS\nSpray Booths\n\n\nMedical doesnt include Skin Laser Clinics\nMedical includes dental/labratory & Physio/Chiro only\nAngri and Catering must have Director/Borrower with asset backing',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloon payments are allowed and are considered on a case by case basis\n\nTypically, ballons wont be approved on assets that are over 10 years old at END of term.\n\nContact BDM to discuss options for applicant',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: 'Grow Wont fund beauty Equipment',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '4%',
              summary:
                'Business Loan\nUp to 4% of facility limit\n\nOverdraft\n1.00% of Facility Limit, + 75% of the facility establishment fee',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary: 'Grow Finance Pty Ltd or Grow Funding Pty Ltd',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: '500 Guarantor / Director',
              summary: '500 Guarantor / Director',
            },
            secured: {
              label: 'Minimum 475',
              summary:
                'Company Score Minimum (not applicable if under $200k lend)\nLow Doc -  475 \nFull Doc - 475\nNo Doc - N/A\n\nDirector Score Minimum\nLow Doc - 500\nFull Doc - 500\nNo Doc - 600\n\nAdditional Directors > 450 with no adverse credit history \n\nDirectors scores under 600 may require a 20% deposit.',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Case by Case',
              summary: 'Discuss with BDM prior to submission',
            },
            secured: {
              label: 'Contact BDM',
              summary:
                'Best to workshop with BDM \n\n2% rate increase to applicants with and Paid Adverse on file, unless its a Paid Telco/Utility under $1000',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No Doc \nFor Motor Vehicles: Non asset-backed above $75k - 20%\nFor all other Assets: Non asset-backed above $100k - 20%\n\nLow Doc: \n• For Motor Vehicles: Not Asset Backed <$75k, 20% deposit OR 1.00% uplift to above base rate. \n• For all assets: Non Asset backed and Director score < 600 may  require 20% deposit\n\nFull-Doc\n•Deposit may be requested based on overall profile and asset age/value. \n•Directors score < 600 may require a 20% deposit.',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Most recent completed financials\nATO Portals \nAged debtors & Creditors\nDebt Commitment Schedule\n12mth bank link\n\nGrow may request the Profit and Loss + Balance sheet for the current financial year, dependign on the time of year the application is made.',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'See More',
              summary:
                'No Doc\nNo financial documents needed\n\nLite Doc\nLast 12 months of business bank statements required',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Asset finance: \nNet Present Value (amortised principle) + all future interest discounted by 3%   \n\n e.g. If the asset was financed at 8%, their future interest would be calculated at 5%',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Non Preferred Sectors\nFitness\nBeauty Industry\nProperty Development\n\nOnly considered for Property Owners\nConstruction\nHospitality\nEvent Management',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund exotic vehicles",
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                '12 months business bank statements required on all applications\n\nLast 2 years Accountnat Prepared financials required for loan amounts > $300,000',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Applicants who are asset-backed and have confirmable credit preferred',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Overall rule is case by case, but the minimum is 50% shareholding and 1 director.\n\nFor cars, you can typically apply this method, for larger assets/lends, we may require 100% shareholding, depending on the strength of the client. \n\nAlso, for very large business’ we will lend with 0 director guarantees.',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Loan\nProperty Owner\n$500,000 \nNon-Property Owner\n$100,000 \n\nOverdraft\r\nProperty Owner\r\n$300,000 \r\nNon-Property Owner\r\n$50,000',
            },
            secured: {
              label: 'Min: $10,000\nMax: $2,000,000',
              summary:
                'Minimum and Maximum lend amounts are based on the application type\n\n\n\nNO DOC \nAsset Backed\nMotor Vehicles: $200,000 ($180k per vehicle) \nTier 2: $200,000\nTier 3 & 4: $150,000\n\nNon-Asset Backed \nMotor Vehicles: $150,000\nTier 2: $150k\nTier 3 & 4: $100k\n\nLOW DOC \nAsset Backed\nMotor Vehicles: $500,000 (max $180k per vehicle)\nTier 2: $500,000\nTier 3: $300,000\nTier 4: $250,000\n\nNon-Asset Backed \nMotor Vehicles - $150,000\nTier 2: $150,000\nTier 3 & 4: $150,000\n\nFULL DOC \nAsset Backed\nMotor Vehicles: $500k ((max $180k per vehicle) \nTier 2: $1,000,000\nTier 3 & 4: $500,000\n\nNon-Asset Backed \nMotor Vehicles: $150,000\nTier 2: $250,000\nTier 3 & 4 - $10,000 - $150,000\n\n\nPlease Note: If GST is under 12 months, maximum lend is $250,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Loan\n• $395.00 for limits ≤ $100k \n• $795.00 for limits > $100k\n\nOverdraft\n• $395.00 for limits ≤ $100k \r\n• $795.00 for limits > $100k\n+\nUp to 2.50% of the facility limit',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose Acceptable',
              summary: 'Any Business Purpose Acceptable',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '1-36 months',
              summary: '1-36 months',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary: 'Contact BDM to discuss loan terms',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Expand to see More',
              summary: '• Business Loan\n• Overdraft',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc and low-Doc',
              summary:
                'Grow offer both a No Doc policy, and a Low-Doc policy, both have different maximum loan amounts. \n\nUnder the no Doc policy, No financial documents or figures are required for approval.\n\nUnder the Low Doc policy, 12 months business bank statements are required, and the maximum loan amount is higher than their No-Doc Policy\n\nPlease consult the Grow Matrix PDF in the Grow Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Contact BDM',
              summary:
                'No firm policy information on maximum LTR/LVR.\nContact BDM to discuss applicants circumstances',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'There isn’t a minimum monthly turnover set however it gets challenging when monthly turnover is under $20k',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Grow only provide funding to ABN holders',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'W',
              summary: 'Repayments are generally set to Weekly in Arrears',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Loan\n$395 for limits <$100,000\n$795 for limits >$100,000\n\nOverdraft\nFacility fee to maturity',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grow will fund Prime movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration - if Registerable asset\nOriginal proof of purchase to confirm ownership - may be requested for non registarable assets.\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if asset under finance)\nAsset Inspection (see below)\n\n\nDigital Asset Inspection Report to be completed by:\nOlasio\n\nGrow will conduct a desktop valuation of the asset once docs are recieved.',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Loan\nProperty Owner = 14.99%\nNon Property Owner = 19.99%\n\nOverdraft\r\nProperty Owner = RBA+11% of used limit\r\nNon Property Owner = RBA+15% of used limit',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Percentage Rate',
              summary: 'Annual Percentage Rate',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Grow will consider Refinances.\n\nFull valuation required and Grow will fund the Forced Liquidation Value (20%-30% less than Fair Market Value)\n\n\nBalloon Refinances considered for Tier 1 and Tier 2 assets with the following: \n• Loan statement from current financier showing good conduct\n• Up to $150k\n• Must be within 3 months of end of term\n• All other standard credit requiremnts per policy',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Not accepted',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Hospitality (exceptions for really strong established business’. This is more narrowed down to cafes, bars and restaurants)\nFitness\nBeauty\nRide Share',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Sale leaseback within 90days of invoice date are accepted - dealer sales only. \n\nGreater than 90 days is treated as capital raise',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Directors Guarantee required\n\nProperty caveat for loans >$150,000\n\nALLPAPS Required for loan amounts >$250,000',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Max loan is based on the monthly turnover and available cashflow to service the loan, the max loan amount is roughly equal to the monthly revenue however this is dependant on current debt commitments',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Grow classifies applicants as asset backed where the property is held\nin the name of their spouse for equipment lends up to $150,000.00.\n\n \n*Director not listed on title or mortgage statement is subject to\nsatisfactory comparable credit reference.',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'Business must have a registered ABN for at least 1 years prior to application',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'Minimum 2 years ABN, 1 year GST',
              summary:
                "Minimum 2 years ABN, 1 year GST\n\nPlease note, there's a 3% add-on to the rate if GST < 2 years",
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: "Warranties can't be included",
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'sales@dynamoney.com',
          phone: '1300001420',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'clientservices@dynamoney.com',
          phone: '1300001420',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Michael Trinh',
            type: 'Individual',
            email: 'michaelt@dynamoney.com',
            phone: '0480039370',
            position: 'Partner Sales',
          },
        ],
        'New South Wales': [
          {
            name: 'George Steele',
            type: 'Individual',
            email: 'georges@dynamoney.com',
            phone: '0480039287',
            position: 'BDM',
          },
          {
            name: 'Elaine Song',
            type: 'Individual',
            email: 'elaines@dynamoney.com',
            phone: '0480039368',
            position: 'BDM',
          },
          {
            name: 'Alyse Neilson',
            type: 'Individual',
            email: 'Alysen@dynamoney.com',
            phone: '0455617794',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Ryan McQuilty',
            type: 'Individual',
            email: 'Ryanm@dynamoney.com',
            phone: '0472514654',
            position: 'BDM',
          },
          {
            name: 'Ellis Curran',
            type: 'Individual',
            email: 'ellisc@dynamoney.com',
            phone: '0459457297',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Victoria Graves',
            type: 'Individual',
            email: 'Victoriag@dynamoney.com',
            phone: '0472588317',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Victoria Graves',
            type: 'Individual',
            email: 'Victoriag@dynamoney.com',
            phone: '0472588317',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Scott Clarke',
            type: 'Individual',
            email: 'scottc@dynamoney.com',
            phone: '0472502809',
            position: 'BDM',
          },
          {
            name: 'Chanel Coombs',
            type: 'Individual',
            email: 'chanelc@dynamoney.com',
            phone: '0484790456',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Scott Clarke',
            type: 'Individual',
            email: 'scottc@dynamoney.com',
            phone: '0472502809',
            position: 'BDM',
          },
          {
            name: 'Chanel Coombs',
            type: 'Individual',
            email: 'chanelc@dynamoney.com',
            phone: '0484790456',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Earlypay',
    logo: 'lender-logo-earlypay',
    categories: ['midprime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '167003749321',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'See More',
              summary: '2 years ABN and GST for all products',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No age restrictions on primary assets (Wheeled and Tracked assets considered Primary). \n\nSome age restrictions on secondary assets depending on asset types \n\nTertiary assets need to be brand new. \n\nThe BDMS are well versed with the asset types that fall under each class so will be able to guide the broker.',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Earlypay will fund a wide range of assets, as long as it makes sense to the buisness.\n\nAssets they won't fund:\nTelephones\nPOS\nScaffolding\nVending/Gaming Machines\nGym Equipment\nUnderground Mining Equipment\nRetail Fit Outs\nLivestock\nArtwork\nExotic or Supercars\nDrones\nBeauty Equipment\nMarine\nAviation\n\n\nIf unsure, please call BDM to discuss.",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Considered for newer Wheels & Tracks\n\nContact BDM to consult',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No',
              summary: "Earlypay won't lend to discharged bankrupts",
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '5% p.a trail commision',
              summary: 'Trail commision paid on drawn limit',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Classic Funding Group Pty Ltd trading as Earlypay Equipment',
              summary:
                'Interested Party to be listed as:\n\n"Classic Funding Group Pty Ltd trading as Earlypay Equipment"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'No set policy around this. Discuss with BDM if unsure.',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'No Minimum',
              summary: null,
            },
            secured: {
              label: '524',
              summary: 'Minimum 524 credit score. Earlypay will use the highest garantors credit score',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Negative Data',
              summary: 'Earlypay dont run a comprehensive credit report.',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary:
                'Case by Case. Earlypay are more flexible with telco and utility defaults but can be flexible when weighing everything up. Contact BDM to discuss case by case.',
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Case by Case. Earlypay are more flexible with telco and utility defaults but can be flexible when weighing everything up. Contact BDM to discuss case by case.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '20% required for non property owners - or additional collateral in lieu of deposit',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Completed Application with client background,\nfull description of assets and reason for finance\n• Signed Privacy noting Earlypay\n• 12 months Bank Statements - link to be provided\n• Signed Asset and Liabilities Statement\n• Copy of ATO portal both ITA and ICA for 12 months\n\n\n• Copy of work source contract - On Request\n• Commitment schedule - On Request\n• Management Accounts YTD - On Request\n• BAS statement - On Request\n• Accountant prepared financials - On Request\n• Debtors and Creditors Ledger - On Request\n• Cashflow Forecasts - On Request',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• 12 months Bank Statements - link to be provided\r\n• Copy of ATO portal both ITA and ICA for 12 months',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'No set policy for early payout fees. Contact BDM to discuss.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary:
                'Scaffolding & Construction that has progress payments, retentions, or contract clauses \nRecruitment only for labour hire- we don’t fund commissions in any  industry. Marketing tricky as well as they tend to be susbscriptions.',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund exotic cars",
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Earlypay require a paper trail eg:\n • Purchase order\n• proof of delivery\n• a debtors ledger & a creditors ledger',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'With support from an Earlypay registered valuer.',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors needed to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '$50 to $500,000\n\n$500,000 - $1,500,000 accepted if current Invoice funding client\n\n\nBank Statements Only\n• Up to $500k Wheels and Tracks\n• Up to $250k Secondary Assets\n• Up to $150k for non-property owners\n\nFull Doc Requirements\n• >$250k Secondary Assets\n• >$150k for non-property owners',
            },
            unsecured: {
              label: '$50,000 to $15 million',
              summary: null,
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: '2%-3%',
              summary: 'Origination fee determined by loan size',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Invoice Financing - any legitimate business purpose',
              summary: null,
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Minimum 6 months line of credit',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Up to 60 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Invoice Funding only',
              summary: 'Invoice Funding only',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low Doc',
              summary: '12 months of bank statements are required for the Express product',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '100%',
              summary: null,
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: 'N/A',
              summary: 'Assessed on invoices owed, not turnover',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Borrowers need to be an ABN holder',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Custoemr Credit Tems: 7-90 Days',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Varies Case by case.\n\nUsually it is the minimum monthly figure multiplied by the remaining months left on their contract',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'With support from an Earlypay registered valuer.',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Proof of Ownership (Original Invoice)\n\n • Rego Papers (for applicable assets)\n\n• Payout Letter on Asset (if this applies)\n\n• Tax Invoice\n\n• Drivers Licence\n\n• Bank Statement or Bank Deposit Slip confirming Vendor banking details',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '1.7%-2.6% 30 day Rate - rates from 7.99% per annum',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Earlypay will fund mid-term refinances',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Not Motor Vehicles\n\nWill consider Trucks and Trailers with support from a registered valuer.',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Restricted Assets\nTelephones\nPOS\nScaffolding\nVending/Gaming Machines\nGym Equipment\nUnderground Mining Equipment\nRetail Fit Outs\nLivestock\nArtwork\nExotic or Supercars\nDrones\nBeauty Equipment\nMarine\nAviation\n\n\nRestricted Sectors\nCasinos\nGaming\nAdult Services\nUnderground Mining',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                '• Wheels & Tracks up to $500k - up to 100% Market Value\n\n• Secondary Assets purchased new from a registered supplier in the last 6 months- Up to $250k up to 80% of Purchase Price\n\n\nRequired:\nProof of ownership\nValuation\nAsset Inspection',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Usually not applicable - property can be required for larger transactions',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'As this is only an invoice Finance product, it is about the strength of the clients debtors as they are the ones that will be paying Earlypay back. \n\nThey need to be on credit terms, invoice B to B for completed work or delivery.',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: 'Guarantor needs to be on land title to be considered a property owner',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'No start-up policy available',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'See More',
              summary: 'Case by case - contact BDM to discuss before submission.',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'No Minimum',
              summary: null,
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'Must be a PR or Citizen',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Lolia Napernikova - Settlements',
          type: 'Broker Support',
          email: 'lolia.napernikova@earlypay.com.au',
          phone: '0403958155',
          position: null,
        },
        {
          name: 'Thai Hoang - Credit',
          type: 'Broker Support',
          email: 'thai.hoang@earlypay.com.au',
          phone: '0448107716',
          position: null,
        },
        {
          name: 'Steve Morrison - Credit',
          type: 'Broker Support',
          email: 'stephen.morrison@earlypay.com.au',
          phone: '0466822932',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Care - Invoice Finance and Line of Credit',
          type: 'Customer Support',
          email: 'hello@earlypay.cm.au',
          phone: '1300760205',
          position: null,
        },
        {
          name: 'Customer Care - Equipment Finance',
          type: 'Customer Support',
          email: 'customercare@classicfg.com.au',
          phone: '1300760205',
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'Bruce Meredith',
            type: 'Individual',
            email: 'bruce.meredith@ealypay.com.au',
            phone: '0448052069',
            position: 'Regional Manager',
          },
          {
            name: 'Will Gilbert',
            type: 'Individual',
            email: 'will.gilbert@earlypay.com.au',
            phone: '0466286744',
            position: 'BDM',
          },
          {
            name: 'Damian Halton',
            type: 'Individual',
            email: 'damian.halton@earlypay.com.au',
            phone: '0409733214',
            position: 'BDM',
          },
          {
            name: 'Drew Vautin',
            type: 'Individual',
            email: 'drew.vautin@earlypay.com.au',
            phone: '0420513299',
            position: 'BDM',
          },
          {
            name: 'Matthew Thursfield',
            type: 'Individual',
            email: 'matthew.thursfield@earlypay.com.au',
            phone: '0499908252',
            position: 'State Manager',
          },
        ],
        'New South Wales': [
          {
            name: 'Amanda Keneally',
            type: 'Individual',
            email: 'amanda.keneally@earlypay.com.au',
            phone: '0410597890',
            position: 'State Manager',
          },
          {
            name: 'Tony Harmey',
            type: 'Individual',
            email: 'tony.hamey@earlypay.com.au',
            phone: '0400177007',
            position: 'BDM',
          },
          {
            name: 'David Conroy',
            type: 'Individual',
            email: 'david.conroy@earlypay.com.au',
            phone: '0481900568',
            position: 'BDM',
          },
          {
            name: 'David Wright',
            type: 'Individual',
            email: 'david.wright@earlypay.com.au',
            phone: '0413699577',
            position: 'Senior BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Amanda Keneally',
            type: 'Individual',
            email: 'amanda.keneally@earlypay.com.au',
            phone: '0410597890',
            position: 'State Manager',
          },
          {
            name: 'Tony Harmey',
            type: 'Individual',
            email: 'tony.hamey@earlypay.com.au',
            phone: '0400177007',
            position: 'BDM',
          },
          {
            name: 'David Conroy',
            type: 'Individual',
            email: 'david.conroy@earlypay.com.au',
            phone: '0481900568',
            position: 'BDM',
          },
          {
            name: 'David Wright',
            type: 'Individual',
            email: 'david.wright@earlypay.com.au',
            phone: '0413699577',
            position: 'Senior BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Aneesh Trikha',
            type: 'Individual',
            email: 'aneesh.trikha@earlypay.com.au',
            phone: '0419644224',
            position: 'State Manager',
          },
          {
            name: 'Michael Price',
            type: 'Individual',
            email: 'michael.price@earlypay.com.au',
            phone: '0419926427',
            position: 'BDM',
          },
          {
            name: 'Bevan Weerasinghe',
            type: 'Individual',
            email: 'bevan.weerasinghe@earlypay.com.au',
            phone: '0450933497',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Aneesh Trikha',
            type: 'Individual',
            email: 'aneesh.trikha@earlypay.com.au',
            phone: '0419644224',
            position: 'State Manager',
          },
          {
            name: 'Michael Price',
            type: 'Individual',
            email: 'michael.price@earlypay.com.au',
            phone: '0419926427',
            position: 'BDM',
          },
          {
            name: 'Bevan Weerasinghe',
            type: 'Individual',
            email: 'bevan.weerasinghe@earlypay.com.au',
            phone: '0450933497',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Aneesh Trikha',
            type: 'Individual',
            email: 'aneesh.trikha@earlypay.com.au',
            phone: '0419644224',
            position: 'State Manager',
          },
          {
            name: 'Michael Price',
            type: 'Individual',
            email: 'michael.price@earlypay.com.au',
            phone: '0419926427',
            position: 'BDM',
          },
          {
            name: 'Bevan Weerasinghe',
            type: 'Individual',
            email: 'bevan.weerasinghe@earlypay.com.au',
            phone: '0450933497',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Aneesh Trikha',
            type: 'Individual',
            email: 'aneesh.trikha@earlypay.com.au',
            phone: '0419644224',
            position: 'State Manager',
          },
          {
            name: 'Michael Price',
            type: 'Individual',
            email: 'michael.price@earlypay.com.au',
            phone: '0419926427',
            position: 'BDM',
          },
          {
            name: 'Bevan Weerasinghe',
            type: 'Individual',
            email: 'bevan.weerasinghe@earlypay.com.au',
            phone: '0450933497',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Finance 1',
    logo: 'lender-logo-finance1',
    categories: ['subprime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '156245827319',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Silver:\nFrom 6mths Trading/ABN registration\n\nGold:\nFrom 12 Months Trading/ABN Registration\n\nPlatinum:\nFrom 18mths Trading/ABN Registration\n\nAdditional Notes:\nDay 1 ABN may be considered for strong applicants\n•Typically minimum 6mths active ABN\nMinimum 6mths GST Registered for loans greater than $75k',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Silver\n25yrs end of term\n\nGold and Platinum\nNo set limit, at Finance Once Commercial discretion',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Finance 1 will fund most assets they can take a PPSR over such as: \n\nPrimary Assets\n• Motor vehicles\n• Trailers\n• Commercial vehicles\n• Trucks\n• Prime movers (no tonnage limit)\n• Cranes\n• Caravans\n• Campervans\n• Motor homes\n• Motorbikes\n• ATV – Quadbikes and Buggies\n• Buses\n• Forklifts\n• Yellow goods\n• Wheeled agricultural equipment\n• Wheeled construction equipment\n• Earthmoving equipment\n• Food trucks\n• Access equipment – boom/scissor Lifts\n• Trailer based equipment\n• Boats and Marine\n\nSecondary Assets\n• Non-wheeled construction equipment\n• Non-tracked construction equipment\n• Mechanical equipment\n• Workshop equipment\n• Electrical equipment\n• Industrial equipment\n• Roadmaking equipment\n• Engineering equipment\n• Forestry machinery and equipment\n• Compressors and generators\n• Lathes\n• Beauty equipment\n• Medical equipment\n• Dental equipment\n• Hospitality equipment\n\nExcluded Assets\n• Gym equipment\n• Skip bins\n• Solar equipment\n• Renewable energy equipment\n• Scaffolding\n• Hand tools\n• Electronic equipment\n• IT equipment (i.e., servers, computers,\nnetworking hardware)\n• POS systems\n• AV and video equipment\n• Asset fixed to premises',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'Balloon payments not available',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged Bankruptcy',
              summary:
                'Silver:\nDischarged 1 day \n\nGold:\nDischarged 6mths\n\nPlatinum:\nDischarged 12mths \n\nCurrent Bankruptcy not accepted',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Finance One will fund beauty Equipment',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Up to $1100',
              summary:
                '$8k - $14k: 10% up to maximum $990 (GST inclusive)\nOver $14k: Up to maximum $1100 (GST Inclusive)',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: 'Up to 8%',
              summary: 'Up to 8%',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Interested Party to be listed as either:\n\n"Finance One Commercial" \n"Finance One Commercial pty Ltd" \n"Finance One Pty Ltd"\n"Finance One"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund classic vehicles. Confirm application with BDM prior to submission',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Multiple Short-Term cash loans will be a knockout\n\nSilver:\n1 payday within 180 days bank statement period \n\nGold:\nNo cash or payday loans accepted\n\nPlatinum:\nNo cash or payday loans accepted',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'No Minimum',
              summary: 'No Minimum',
            },
            secured: {
              label: 'No Minimum',
              summary: 'No Minimum credit score\n\nEquifax report must be provided to lender upon submission',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Equifax Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to  more',
              summary:
                'Finance One does not allow finance defaults within 12mths\n\nAny defaults on file need to be noted and explained on submission',
            },
            secured: {
              label: 'No finance defaults',
              summary:
                'Silver:\nNo unpaid finance defaults within 12mths, any other finance default greater than $5k must be paid or in payment arrangement\n\nGold:\n No unpaid finance defaults within 24mths, no other defaults listed within 12mths, no unpaid finance defaults over $3k\n\nPlatinum:\nNo finance defaults, no other defaults listed within 12mths. Unpaid defaults considered if listed more than 12mths.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary: "New ABN's only - require 10% deposit\n\nNo minimum deposit required for all other applications",
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Finance One don't have a difference between their Full-Doc and Low Doc policies.\n\nApplicant qualifies for max lend and policy based on the criteria outlined above. \n\nDocuments and information required:\n\nDetails of applicant’s business activities and finance requirements and objectives, including possible future changes to circumstances\n\nBusiness Purpose Declaration\n\nMost recent 6months(180days) of electronic statements for all bank accounts in the relevantentity/business name (bankstatements.com or similar format only)\n\nCurrent copy of applicant’s credit file with notes about any defaults\n\nComments about anything else that will assist with our assessment.",
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Bank Statements',
              summary: '180 days buisness bank statements required for all applications.',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Yes',
              summary: '60% discount of remaining interest',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'At Finance Ones discretion',
              summary: 'At Finance Ones discretion',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Will fund Exotic Vehicles for PTY LTD entities, however, not for sole traders.\n\nIf unsure, confirm with BDM before submission.',
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: '6 months statements (illion only)',
              summary: '6 months statements (illion only)',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grey imports acceptable \nMust be for Trade/ commercial use only',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors needed to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 to $50,000',
              summary: 'Platinum - $5,000 - $50,000\nGold - $5,000 - $35,000',
            },
            secured: {
              label: 'Min: $5,000\nMax: $150,000',
              summary:
                'Minimum and Maximum lend amounts are based on the application type and applicants risk tier\n\n\nSilver:\n$8,000 - $50,000\n\nGold:\n$8,000 - $150,000\nMax $75,000 if not property backed, or not GST registered\n\nPlatinum:\n$8,000 - $150,000\nMax $75,000 if not property backed, or not GST registered',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '3% of loan amount\n\n$27 monthly service fee',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                '• Expand the business or pay for acquisition expenses.\r\n• Purchase, upgrade or repair business equipment and technology.\r\n• Additional stock purchasing for the business.\r\n• Fit out and upgrade business premises.\r\n• Initial rebranding and marketing costs.\r\n• Mechanical repairs for motor vehicles.\r\n• Working capital.',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '1 - 36mths',
              summary: 'Up to 36 months',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax 84 Months',
              summary:
                'Maximum loan term is based on the applicants risk tier\n\nSilver:\n• Minimum 12 Months\n• Maximum 60 Months\n\nGold:\n• Minimum 12 Months\n• Maximum 84 Months\n\nPlatinum:\n• Minimum 12 Months\n• Maximum 84 Months\n\nIf loan term is 84 Months, Max age of asset must be <15 years at EOT',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Business Loan Only',
              summary: 'Business Loan Only',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Self-Dec',
              summary:
                'Finance 1 offer a Self-Dec policy, meaning some financial documents are required for approval, and financial figures need to be declared.\n\n6 months business bank statements will be needed.\n\nPlease consult the Finance One Commercial Guide PDF in the Finance One Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '160%',
              summary: 'Maximum LVR of 160% across all tiers',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: 'N/A',
              summary: 'N/A',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Finance One wont fund a commercial loan for a PAYG client.',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly\nForntightly\nMonthly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'No payout fees',
              summary: 'No payout fees',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Finance One will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration - if Registerable asset\nOriginal proof of purchase to confirm ownership - may be requested for non registarable assets.\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if assetunder finance)\n\nInspection\nCurrent Roadworthy or Finance One Commercials Vehicle Inspection Report completed and signed by authorised inspector\nVerimoto also accepted',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '17.45% - 26.45%',
              summary: '17.45% - 26.45%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Simple Interest',
              summary: 'Annual Simple Interest',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider Refinancing on a case by case basis.\n\nConsult with BDM.',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Yes, just require an email from client validating they know the vehicle is on the WOVR and they are happy to proceed with the purchase.',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary: 'No set restrictions - case by case - contact BDM to discuss if unsure.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Sale and Buyback options are available on any road registered asset, regardless of when the asset was purchased. Asset needs to be owned by the same entity as the borrower.',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'No',
              summary: 'No security needed',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'At Finance Ones discretion based on 180 days of recent electronic bank statements',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary:
                'Not accepted to meet a policy requirement however it is considered as a strength when assessing an application',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Day one ABN considered with continuity\n\nWork source letter or contract, industry experience, and 10% deposit required.',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'The Rideshare + Taxi Policy Eligibility\r\nABN | 6 months trading & GST registered \r\nDeposit | minimum 10% \r\nMax lend | $55,000* + fees \r\nTerm | 48 months or 60 months for new to 2 years\r\nAll other Commercial credit criteria applies.',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: '6mths ABN',
              summary: 'Minimum 6mths active ABN or ACN\n\nMinimum 6mths GST registered for loans greater than $75k',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'See Below',
              summary:
                "May accept 482 and 485 visa's, however, need a minimum expiry date of 2 years remaining  for commercial lends.",
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'The lesser of 20% of purchase price, or $3500 - no indiviual policy to exceed $2,000. \nTyre & Rim insurances are not accepted',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: '18 - 70 years old',
              summary:
                'Applicant must be atleast 18 years of age to apply\nApplicant must not be older than 70 years of age at the end of the loan term',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Maximum 25 years at end of term \nCan go outside guidelines on strong clients\n\nPetrol - Maximum 250,000 KMs\n\n Diesel - Maximum 350,000 KMs\n\nContact BDM to discuss options outside of these guidelines',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'Finance One do not have a minimum age of credit file requirement\n\nAssessed on a case-by-case basis',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Motor Vehicles\nMotorbikes\nCaravans and Camper Trailers',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'No Balloon payment allowed',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Tiered \n\n\nUp to 30 days overdrawn is acceptable. More acceptable if an overdraft is evident. Will accept up to 6 non financial dishonours and 2 financial dishonours.\n\nEconomy\n\nOverdrawn 0-30% Okay, 30-40% Marginal, 40%+ Generally Declined, 2 Finance related direct debit dishonours in 3 mths will be declined. 7 accumulative direct debit dishonours within 3 mths will be declined',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Bankruptcy must be discharged \n\nPart IX will do in term if more than half way through',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Applicants with only income from government payments are considered under the Finance1 Economy product - Will be capped at $10k',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Finance One" or "Fin One Pty Ltd"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Allowed and does not have a set maximum that is an instant Knockout. \n\n Will look at both paid and unpaid court actions and will be considered based on the overall strength of the rest of the applicants profile',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Maximum 8',
              summary:
                'More than 8 enquiries may not be assessed as Gold Profile and may be downgraded in profile. \n\nMore than 8 payday lender enquiries in 6 months prior to application will be declined',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'No minimum credit score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Any',
              summary:
                'Platinum\nDefaults considered after 24mths, total amount not to exceed $2,000\n\nGold\nDefaults considered after 18mths, total amount not to exceed $3,000\n\nSilver\nDefaults considered after 12mths, total outstanding amount not to exceed $4,000\n\nBronze\nDefaults considered after 6mths, total outstanding not to exceed $7,000\n\nEconomy\nDefaults considered after 6mths',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'No',
              summary:
                'Primary applicant must have a valid drivers license \n\nOverseas licenses accepted if not expired',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Nil',
              summary: 'Finance One has no early termination fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'Finance One does not offer Electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time:\nMinimum 1 month\n\nPart time:\nMinimum 1 month\n\nCasual:\n Minimum 3 months\n\nSelf-Employed:\nMInimum 3 months',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Finance One will consider first time lends\nTypically capped at $12k',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$5,000 - $75,000',
              summary:
                'Platinum & Gold \n$8,000 - $100,000\n\nSilver\n$$8,000 - $50,000\n\nBronze\n$8,000 - $25,000\n\nEconomy\n$5,000 - $10,000',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '36 - 84mths',
              summary:
                'Minimum 36 Months \nMaximum 84 Months\n\nIf applicant is silver risk tier maximum loan term is 72 Months\nIf applicant is bronze risk tier maximum loan term is 60 Month',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '160%',
              summary:
                'Maximum LTV of 160% Retail value \n\nNote:\nMotor Vehicles, Motorcycles must be Road Registered',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: '$5,000 maximum \nNeeds 12 months of confirmable credit from that loan',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Self declared income - no payslips or proof of income needed unless requested by lender',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'No cut and dry policy. \n\nWill take into account the overall financial management/bank statement conduct of the applican to ascertain if there is reliance on the pre-pay facilities. \n\n• E.G. Is there also a reliance on payday loans, commitments being met without dishonours and overdraws and what is the general fund retention',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'No more than 2 Pay Day loans in a 3 month period.\n\nApplicants risk tier affects number of acceptable payday loans:\n\nGold - Maximum 1 (if clean credit)\n Silver -  Maximum 1\nEconomy - Maximum 2\nBronze - max 3 but will be max lend $15k\n\nWill take repayments into account for any loan on file regardless of it being paid out or not',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Verimoto/Olasio/Manual Documents\n\nPrivate seller is provided with a link from Verimoto/Olasio and needs to provide:\n\nClear copy of vendor Drivers License (front and back)\nSelfie photo holding ID to confirm identity\nPhoto of each side of asset (including front and back)\nPhoto of odometer\nPhoto of VIN plate \nPhoto of registration plate \nPhoto of interior (front and back)\nCurrent Registration Certificate\nClear PPSR (Verimoto will complete this)\nCurrent Payout Letter (if applicable)\n\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted.\n\nPrivate Seller can also provide manual document siwthout completing verimoto inspection report. Same documents as above will be required. \nMust also provide: \nDigitally Signed private sale tax invoice \n\nNodifi to send Verimoto link & Private Sale Invoice to vendor',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Minimum 12 months\n\n Maximum lend of $75,000',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Remote',
              summary: 'Will consider all locations as long as applicant meets Gold profile\n\nContact BDM to discuss',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Settlement Funds Transfer:\nOvernight Transfer\n\nBefore Loan Documents:\nTax Invoice from Dealership - please provide the dealership contact details\n\nSatisfactory residential reference \n\nProof of address if not noted correctly on drivers licence\n\nSatisfactory Employment reference completed by lender\n\nRequired For Settlement:\nComprehensive Insurance Policy showing Finance One or Fin One Pty Ltd as the interested party. \n\nAll documents signed and returned. \n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealership's contact details so we can arrange to begin the final stages.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time",
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension\nBonus/Commission\nCarers Allowance\nChild Support (Private)\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFoster Care Payments\nFamily Tax A\nFamily Tax B\nInterest/Dividends\nLarge Family Supplement\nOverseas Income\nOverseas Pension\nOvertime\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income\nSalary Sacrifice\nSelf Funded Retirees\nSingle Parenting Payment\nSuperannuation\nWidow Allowance",
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips - no older than 6 weeks & most recent 3 months of statements for all accounts via illion\nSelf Employed: Most recent 6 months of illion bank statements for all accounts in the relevant business name - Nodifi will send a link to the client via SMS to complete this prior to submission \nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement \n\nAll applications require a current copy of applicants credit file & 90 days bank statements via illion\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSelf declared income - no payslips or proof of income needed unless requested by lender',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '4 Tiers',
              summary:
                'Platinum: \nHome Owner /Long Term Renting \n2 years in employment\n\nGold: \nHome Owner / Long Term Renting \n2 years in employment\n\nSilver: \n12 months at current address \n12 months in employment\n\nBronze \n3 months at address, \n3 months full time or 6 months casual',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider if applicant has confirmable credit',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Skilled Visa Only',
              summary:
                'Visas on a case by case. \nBridging and Student visas not accepted \n\nContact BDM to discuss options',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'brokers@financeone.com.au',
          phone: '0747668725',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Custoemr Support',
          type: 'Customer Support',
          email: 'customercare@financeone.com.au',
          phone: '1800346663',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Jamie Miller',
            type: 'Individual',
            email: 'Jamie.Miller@financeone.com.au',
            phone: '0406 727 801',
            position: 'BDM',
          },
          {
            name: 'Matthew Stitt',
            type: 'Individual',
            email: 'matthew.stitt@financeone.com.au',
            phone: '0447226833',
            position: 'Commercial BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Rachel Dart',
            type: 'Individual',
            email: 'Rachel.dart@financeone.com.au',
            phone: '0428 870 297',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Rachel Dart',
            type: 'Individual',
            email: 'Rachel.dart@financeone.com.au',
            phone: '0428 870 297',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Jeff Fiteni',
            type: 'Individual',
            email: 'Jeff.fiteni@financeone.com.au',
            phone: '0400 782 820',
            position: 'BDM',
          },
          {
            name: 'Sarah Bauer',
            type: 'Individual',
            email: 'sarah.bauer@financeone.com.au',
            phone: '0419 943 461',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Jeff Fiteni',
            type: 'Individual',
            email: 'Jeff.fiteni@financeone.com.au',
            phone: '0400 782 820',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Christine Tsesmelis',
            type: 'Individual',
            email: 'Christine.tsesmelis@financeone.com.au',
            phone: '0437 628 778',
            position: 'BDM',
          },
          {
            name: 'Kiran Nair',
            type: 'Individual',
            email: 'kiran.nair@financeone.com.au',
            phone: '0476902871',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Bek Beale',
            type: 'Individual',
            email: 'bek.beale@financeone.com.au',
            phone: '0437 862 116',
            position: 'BDM - Commercial',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Kiran Nair',
            type: 'Individual',
            email: 'kiran.nair@financeone.com.au',
            phone: '0476902871',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Firstmac',
    logo: 'lender-logo-firstmac',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '120256247823',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '12yrs beginning of term \nMaximum 15 years old at end of term (based on build month/year)',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Firstmac can assist with new credit files',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Motor Vehicles Only',
              summary: 'Motor Vehicles',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons are available based on the age of asset:\n\nNew Car:\n36 Month term - 50% max balloon \n48 Month term - 40% max balloon \n60 Month term - 30% max balloon \n\n\nUsed Car: \n36 Month term - 40% max balloon \n48 Month term - 30% max balloon \n60 Month term - 20% max balloon \n\n\n*No balloon for motor vehicles over 4 years old',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '"Edge" profile require bank statements on submission\nBank statements generally not required for standard, but may need to be supplied based on the overall profile.\n\nBank Statement Conduct Needs to have the Following:\n Clean Conduct\nNo Undisclosed Liabilites\nRegular Salary Credits\nTransfer Accounts if Applicable \nNo payday loans evident',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Firstmac will only check the bankruptcy registered if concerns arise (Including Part IX)',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Firstmac Asset Funding Pty Ltd"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must not have any court actions recorded on credit file',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Not Excessive',
              summary:
                'Need to note on submission against all enquiries in the last 12 months with: \n\nThe reason for application \nThe application outcome',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary:
                'Credit score needs to be higher than 500 after current application.\n\nWill use equifax comprehensive data',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary: 'Paid NON Financial ONLY\n\nUtility default must be under $1,000',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'If on learners permit, a parent or a spouse with a full Australian drivers license must go on the insurance policy with them. Cannot be anyone other than a parent or spouse living in the same household.',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '$700 in the first and second years of the loan term\n\n$500 in subsequent years - excluding the final year',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: 'New or Demo Electric Vehicle - 1% rate discount',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time:\nMinimum 6 months\nWill look at continual employment if applicant has worked at least 12 months in the same industry\n\nPart time:\nMinimum 6 months\n Will look at continual employment if applicant has worked at least 12 months in the same industry\n\nCasual: \nMinimum 6mths with current employer\nwith atleast 12mths continuous employment in same occupation & industry\n\n Self Employed: \nMinimum 2 years \nMay consider 12mths trading in current business provided minimum 2 years in previous PAYG employment in same occupation/field & Industry',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will assist with a first time lend, as long as their profile and asset fits criteria',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$5,000 - $150,000\nGreen Cars: $150,000',
              summary:
                'Loan amounts from minimum $5,000 to maximum:\n\n$150,000 for vehicles aged 7 years or less (based on year of build date) at commencement of the loan\n\n$50,000 for vehicles ages 8 years or more (based on year of build date) at commencement  of the loan  \n\n$150,000 for Green cars',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '36 - 84mths',
              summary: 'Minimum 36 Months \nMaximum 84 Months',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '130%',
              summary:
                'New:\nMaximum LTV must equal invoice value \n\nDemo:\nMaximum LTV must equal invoice value \n\nUsed OR Refinance Assets:\nMaximum LTV of 130% Glasses Guide Value\n\nNote:\nFees and Charges have no impact on the LVR calculation',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'No',
              summary:
                'The client needs to cover all negative equity themselves, nil exceptions.\n\nFirstmac are not very keen on financing Negative Equity',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Non borrowing spouse is treated the same as the borrower under policy (document requirements also)\n\n100% of income can be used for servicing\n\nSpouse liabilities and employment details must be captured in application for assessment',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: 'Any pay advance is an automatic knockout',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No',
              summary:
                'Any payday lender activity requires a good explanation on submission.\n\nContact BDM to confirm',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Verimoto Inspection Required\n\n   • The vehicle and seller details will be verified using Verimoto.\n   • A Verimoto login is sent directly to the seller when their contact\n   details are provided in Broker Tools.\n   • If the Verimoto process is successful, a copy of the Verimoto report\n   will be available to view in Document Vault.\n   • Firstmac will log in and review any failed Verimoto reports and\n   contact you for further assistance if required.\n\n\nPayout Figure\n\n   • If the vehicle is under finance, the Seller can upload a Payout figure\n   as part of the Verimoto verification.\n   • The payout figure can also be uploaded using the condition in My Apps\n   in Broker Tools.\n   • If the seller provides a Payout Figure the Broker Tools condition will\n   be removed if the Payout Figure is acceptable.\n\n\nPrivate Sale Invoice\n\n   • Firstmac will generate a Private Sale invoice when the loan contracts\n   are created.\n   • This invoice will confirm the settlement disbursements and must be\n   signed by the seller and purchaser.\n   • An email will be sent to the seller to Docusign the Private Sale\n   Invoice at the time the contracts are generated.\n   • The customer will complete the Private Sale Invoice when they access\n   the loan contracts in onTrack.\n   • Note: the seller will only be required to Docusign the Private Sale\n   invoice - they cannot access onTrack or the loan contracts.',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Refinancing available up to a LTV of 130% Glasses Guide\n\nProof of Ownership will be confirmed via the below standard documents:\n\nCurrent Registration Papers \nWritten Payout Figure - letter from lender to be provided and must be in-date\nVehicle Photos',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Remote',
              summary:
                'If the postcode comes up in the Australian postcode checker, then you will be fine to proceed. There are no postcode resitrictions if the postcode is there',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nGenerally Overnight Transfer\n\nBefore Loan Documents:\nTax invoice for the vehicle being purchased - please provide the dealership contact details\n\nProof of address if not noted correctly on drivers licence.\n\nRequired For Settlement:\nExecuted loan agreement\n\nClient ID Verification - Client to complete digital ID verification in loan portal with the loan contracts \n\nProvide your direct debit details for your repayments\n\nComprehensive Insurance Policy showing Firstmac Asset Funding Pty Ltd as the interested party.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n \nAged Pension\nBonus/Commission\nCarers Allowance\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFamily Tax A\nFamily Tax B\nIncome Protection\nInterest/Dividends\nLarge Family Supplement\nMaternity Leave\nOvertime\nParental Leave\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income (up to 80%)\nSalary Sacrifice\nSelf Funded Retirees\nSickness Allowance\nSingle Parenting Payment\nSuperannuation",
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslip\nSelf Employed: The most recent 2 years full business tax returns or: full financial statements, including balance sheet and profit & loss statements, signed by the borrowers accountant\nRental Income: Most recent rental statement or lease agreement or 3mths bank statements clearly identifying rental credits \nCentrelink: Most recent Centrelink Income Statement \nCasually Employed: Most Recent Individual Tax Return\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nNon-applicant's income and employment hitory & details\nAll household liabilities/living expenses (including those of the non-applicant)\nx2 most recent and consecutive payslips for non-applicant\n\nEDGE Profile: \nCurrent 90 days bank statements - Nodifi will send an illion link directly to the client if required",
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '3 Tiers',
              summary: 'Standard\nNon-Home Owner\nEdge\n\n\n+1% rate for Edge\n+1% rate for Non-Home Owner',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: 'Will not allow tier upgrades',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Skilled Visa Only',
              summary: "Skilled VISA's only \nE.g Sub VISA 189",
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'carloans@firstmac.com.au',
          phone: '1800223999',
          position: null,
        },
        {
          name: 'Commissions',
          type: 'Broker Support',
          email: 'commissions@firstmac.com.au',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Care',
          type: 'Customer Support',
          email: 'customercare@firstmac.com.au',
          phone: '131220',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Tom Moody',
            type: 'Individual',
            email: 'tom.moody@firstmac.com.au',
            phone: '0428 366 152',
            position: 'National Sales Manager',
          },
        ],
        'New South Wales': [
          {
            name: 'Liz Zarb',
            type: 'Individual',
            email: 'liz.zarb@firstmac.com.au',
            phone: '0497 703 354',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Liz Zarb',
            type: 'Individual',
            email: 'liz.zarb@firstmac.com.au',
            phone: '0497 703 354',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Tim Lorenz',
            type: 'Individual',
            email: 'tim.lorenz@firstmac.com.au',
            phone: '0402 897 065',
            position: 'BDM',
          },
          {
            name: 'Yvonne Bellamy',
            type: 'Individual',
            email: 'yvonne.bellamy@firstmac.com.au',
            phone: '0427 738 392',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Hannah Foot',
            type: 'Individual',
            email: 'hannah.foot@firstmac.com.au',
            phone: '0413 195 324',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Hannah Foot',
            type: 'Individual',
            email: 'hannah.foot@firstmac.com.au',
            phone: '0413 195 324',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Kelvin Singh',
            type: 'Individual',
            email: 'kelvinder.singh@firstmac.com.au',
            phone: '0477595760',
            position: 'BDM',
          },
          {
            name: 'Paris Lensky',
            type: 'Individual',
            email: 'paris.lensky@firstmac.com.au',
            phone: '0421697107',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Paris Lensky',
            type: 'Individual',
            email: 'paris.lensky@firstmac.com.au',
            phone: '0421697107',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'FLEXI',
    logo: 'lender-logo-flexi',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '120265711867',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Motor Vehicles\nABN and GST over 2 years\n\nPrimary Assets\nABN > 2 years if <$20k\nABN and GST > 2 years if >$20k\n\nSecondary Assets\nABN > 2 years if <$20k\nABN and GST > 2 years if >$20k\n\nTertiary Assets\nABN and GST > 2 years',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Commercial Motor Vehicles and Primary Assets\nUp to 20 years old at end of term\nTrailers - up to 30 years old\n\nSecondary and Tertiary\nMust be New - no Used',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Primary Assets\nUtilities\nVans\n Trucks\nTrailers\nBuses\nAgricultural equipment\nMaterial Handling\nConstruction and Earthmoving Equipment\nAccess Equipment\n\nSecondary\nMedical Equipment\nMining Equipment\nTrade Tools\nAttachments for Earthmoving Equipment\nPlant Services\nPrinting and Packaging Equipment\nForestry Machinery\nEngineering and Toolmaking Equipment\nWoodworking and Metal Working Equipment\nMechanical Workshop Equipment\nFood Manufacturing Equipment\n\nTertiary\nCatering\nAV and Video Conferencing\nAll IT Assets\nRenewable Energy\nPallet Racking\n Security Systems\nFitouts\nTemp Fencing\nSoftware\nPOS Equipment\n Air Conditioning Units\n Cool Rooms\nSpray Booths\nCatering and Hospitality Equipment\nPortable Buildings\n\n\nWe do not fund Photocopiers, MFD's, Scaffolding, SUV's or Passenger Cars",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloon payments acceptable on Motor Vehciles and primary Assets Only.\n\n30% max, on assets up to 7 years old at end of term.\n\nContact BDM to discussion options for applicant if outside these parameters.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Yes, falls under Tertiary Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Flexicommercial Pty Ltd',
              summary: 'Interested Party to be interested as:\n\n"Flexicommercial Pty Ltd"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'Depends on the industry, loan amount, asset etc. If the score is too low then a full doc assessment will be required. Alternatively Credit may request bank statements to verify trading and income in the industry if the client has no confirmable credit history.',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 580',
              summary: 'Comp Score 580+',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Yes (See Below)',
              summary:
                'will depend on the type of default i.e. telco/utility/council rates/trade are generally okay provided that they’ve been paid and we receive a satisfactory explanation or if in dispute then we will need to be very comfortable with the explanation provided. Financial defaults are a NO.\n\nCredit score still needs to be above the minimum 600.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'See More',
              summary:
                "Required if applicant isn't a property owner.\n\nPrimary Assets: 20% required for loan amounts over $50k\n\nSecondary and Tertiary: 20% required for loan amounts over $20k",
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'We require full background history (not just a short summary, need to know what they do, main clients, previous experience, current fleet size (if transport operators etc) along with the purpose of the loan (replacement/additional if additional we will need work source letter(s)/contract(s) to verify additional work offered etc.). \n\nLast 2 years Financial Statements (Management/Draft of the last Finqncial year ok if within 6 months of financial year ending). \nCurrent Commitment Schedule. \nATO Portals/Running Statements. \n\nAlso depending on the size and complexity of the Deal, Credit may also request to see Cash Flow Projections, Corporate Structure, Bank Statements for the past 6 months, Aged Creditors and Debtors Listings.',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No-Doc application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'We don’t have early termination fees – with a standard chattel mortgage the payout is made up of the remaining payments (discounted by the RBA rate) and any agreed balloon/residual value.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund exotic vehicles",
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will be considered on a case by case basis and require management sign off, must be coming from a Licensed Motor Vehicle Dealership.',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See More',
              summary: 'All directors need to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $10,000\nMax Full Doc: $1,800,000.00',
              summary:
                'Minimum: $10,000.00\n\nPassenger Vehicles: Up to $150,000* \n\nMaximum: $1,800,000.00\n\nMaximum based on overall profile, strength of applicant, strength of financials etc.\n\nThis is for a full application with financials, for more information on the Flexi Low-Doc guide, please consult the Flexi Matrix PDF located in the Flexi Lender Resources folder.\n\n*Applications over $150,000 by exception only',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary: 'Minimum 12 Months \nMaximum 84 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc',
              summary:
                'Flexi offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Flexi Matrix PDF in the Flexi Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'No Set rules for LTV/LVR',
              summary:
                'Flexi has no set rules for this, it is a case by case basis. Consult BDM for more information.\n\nGenerally if the Client is not asset backed then a 20% deposit will be required to absorb this risk.',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Flexi only provide funding to ABN holders',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Flexi will fund prime movers\n\nHowever, all transport operators are required to be asset backed (guarantor or borrower), ABN and GST registered for a minimum of 2 years with checkable commercial credit history.',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Used assets and Private Sale acceptable for Primary assets.\n \nSecondary assets on exception basis\n\nThe Vendor MUST be an ABN holder, cannot be an individual seller with no ABN.\n\nRequirements from seller:\nPhysical inspection confirming existence and condition, including photos of equipment and serial numbers, is required prior settlement.\nFor transaction sizes greater than $20,000.00 Desktop Valuation is required. Photo’s (front, back & sides, km’s / hours & compliance plate) are required and will be accepted from the Seller. – this is done by flexi\nCopy of original supplier’s tax invoice and receipt (where amount financed >$50k)\nProof of full payment in AUD (where amount financed >$50k) OR Stat Dec\nRegistration papers (if applicable)\nTax Invoice to be issued from the Seller to Buyer\nPayout letters from existing financiers addressed to Seller (if applicable)\nPPSR search to be clear of any registration specific or general that may capture equipment to be financed otherwise PPSR release to be provided for settlement\nDeed of Release is required from financier or secured party with All Paps Listed over Seller\nDirection to pay letter from Buyer to FXL for the payout of any existing funder and supplier (if applicable) – this is prepared by flexi\n\n\nInspection Options:\nIn person Inspection - can be carried out by:\nFlexi accredited broker\nQualified equipment inspection service e.g. Redbook\nLicensed mechanics\nMarshall Batteries\nLicensed valuer\nRedbook Video Inspection service\nBroker Video Inspection using FaceTime, Skype or some other recordable audio visual application - inspection should be recorded for audit purposes with screenshots provided for all sides of the vehicle, odometer and compliance plates. The broker would be expected to ensure the person they are meeting with is the seller or a representative of the seller.\n\nDigital inspection services:\nVerimoto\nOlasio by Redbook - both an Asset and an Identify Verification must be booked. We will not accept the Asset only inspection. The ID Verification would normally be conducted by a principal/director of the business',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Refinances are considered when:\n\nExisitng loan to be refinanced has been paid down by more than 50% of the original amount.\nFull Doc only - not considered under No-doc\nPrimary Assets only - if secondary asset, then cponsult with BDM\nRepayments need to  reduce by at least 25% of the current repayment amount',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Yes (Case by Case)',
              summary: 'Only if they’re insurable. Will require the copy of the insurance to verify.',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'No',
              summary: 'No Restricted sectors\n\nWon;t fund Passenger Vehicles',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Flexi can assist with Sale & Buybacks as long as:\n\nThe last payment was made within 6 months. \nProof of transaction needed',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "Flexi won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'Business must have a registered ABN for at least 2 years prior to application',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Warranties can only be included if charged by the dealership',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Payouts/Balance Enquiries',
          type: 'Broker Support',
          email: 'asset.lifecycle@flexicommercial.com',
          phone: null,
          position: null,
        },
        {
          name: 'Credit/Settlements',
          type: 'Broker Support',
          email: 'broker@flexicommercial.com',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [],
      Individual: {
        'New South Wales': [
          {
            name: 'Nicholas Godfrey',
            type: 'Individual',
            email: 'Nicholas.Godfrey@flexicommercial.com',
            phone: '0498 527 473',
            position: 'BDM',
          },
          {
            name: 'Adam Withers',
            type: 'Individual',
            email: 'Adam.Withers@flexicommercial.com',
            phone: '0449 800 660',
            position: 'BDM',
          },
          {
            name: 'Patrick Netrayana',
            type: 'Individual',
            email: 'Patrick.Netrayana@flexicommercial.com',
            phone: '0427 858 259',
            position: 'BDM',
          },
          {
            name: 'Robert Vrvec',
            type: 'Individual',
            email: 'Robert.Vrvec@flexicommercial.com',
            phone: '0439 154 134',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Claire Micari',
            type: 'Individual',
            email: 'Claire.Micari@flexicommercial.com',
            phone: null,
            position: 'BDM',
          },
          {
            name: 'Frank Ikic',
            type: 'Individual',
            email: 'Frank.Ikic@flexicommercial.com',
            phone: '0449 590 610',
            position: 'BDM',
          },
          {
            name: 'Susanna Palapoidis',
            type: 'Individual',
            email: 'Susanna.Palapoidis@flexicommercial.com',
            phone: '0412 888 903',
            position: 'BDM',
          },
          {
            name: 'Rosie Tuccitto',
            type: 'Individual',
            email: 'Rosie.Tuccitto@flexicommercial.com',
            phone: '0419 731 756',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Claire Micari',
            type: 'Individual',
            email: 'Claire.Micari@flexicommercial.com',
            phone: null,
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Susanna Palapoidis',
            type: 'Individual',
            email: 'Susanna.Palapoidis@flexicommercial.com',
            phone: '0412 888 903',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Claire Pickering',
            type: 'Individual',
            email: 'Clare.Pickering@flexicommercial.com',
            phone: '0421 631 018',
            position: 'BDM',
          },
          {
            name: 'Mykolas Kaliacius',
            type: 'Individual',
            email: 'Mykolas.Kaliacius@flexicommercial.com',
            phone: '0415 400 856',
            position: 'BDM',
          },
          {
            name: 'Darryl Jenkin',
            type: 'Individual',
            email: 'Darryl.Jenkin@flexicommercial.com',
            phone: '0418 727 361',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Tony Salvia',
            type: 'Individual',
            email: 'Tony.salvia@flexicommercial.com',
            phone: '0497510024',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Green Light Auto',
    logo: 'lender-logo-greenlightauto',
    categories: ['subprime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '72953228967',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: '18 - 65 years old',
              summary:
                'All applicants must be 18-65 years old at commencement of loan\n\nApplicants 21 and under are capped at $20k NAF',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Cars - Maximum 17 years at end of term\nMotorbikes - Maximum 12 years at end of term\n\nPetrol - Maximum 250,000 KMs\nDiesel - Maximum 300,000 KMs',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'No Minimum',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Motor Vehicles\nMotorbikes',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'No Balloon payment allowed',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Green Zone: \nAcceptable : 0-2 dishonours, 0-15days in negative, 0-2 payday loans). \n\nRed Zone:\nCan have one category active: 3-5 dishonours, 16-31days in negative, 3 active payday loans). \n\nBlack Zone:\nDeclined: +6 dishonours, 32+ days in negative, 4+ active payday loans (can condition paydays)',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Bankruptcy must be discharged\nPart IX will do in term, if over 12 months old but will be subject to a max loan amount of $20k',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary:
                'Applicants must have a secondary source of income, and must have a minimum of 3 months evidenced through banking transactions\n\nEligible Benefits:\n\nFamily Tax Benefit A & B\nJob Seeker (used in combination with parenting payments)\nVeterans Affairs Pension\nCarer Payment\nChild Support Payments\nSingle Parent Payment\nPartnered Parent Payment\nChild Care Benefit\nRent Assistance (Grant date must be >3mths)\nBenefits must have a minimum of 3mths evidenced through banking transactions and applicants must not be recipients of a Centrelink emergency payment in the last 30days',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Green Light Auto Finance"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Applicant must not have any court actions recorded within the last 24 months',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary: 'No limit on credit enquiries',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 325',
              summary: 'Minimum score of 350\n\nUses equifax negative data',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Any',
              summary:
                'Maximum of 3 unpaid defaults, no limit on paid defaults.\n\nVehicle finance defaults must be more than 24 months old.  \nNo unpaid default in past 6 months\nDefault under 24 months - allow 3.8% of outstanding amount',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Primary Applicant must have a current Australian Drivers License, conditions apply to learner drivers with Max NAF of $20k, and vehicle selected must match any license restrictions.',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '$990 in the first year\n$792 in the second year\n$594 in the third year\n$396 in the fourth year',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'Green Light Auto does not offer Electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time:\nMinimum 2 months, with the ability to demonstrate last 90 days regular income. Employment contract/letter of offer to be provided if still within probation period\n\nPart time:\nMinimum 2 months, with the ability to demonstrate last 90 days regular income. Employment contract/letter of offer to be provided if still within probation period\n\nCasual:\n Minimum 3 months in current role and the ability to provide last 24mths of employment history \n\nSelf Employed:\nMust have, at minimum, the last Notice of Assessment & Business Activity Statement. NOA to be no older than 18mths from the end of the last FY',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Green Light Auto will consider first time lends',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$6,000 - $45,000',
              summary: 'Main Product\n$6,000 - $45,000 (exc fees)\n\nBudget - Centrelink Only\nCapped at $12,500 NAF',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '36 - 60mths',
              summary:
                'Minimum 36 Months \nMaximum 60 Months\nMaximum 48 Months - Motorcycles\n\nCentrelink Only 3-4 years \nBronze/Silver/Gold/Platinum 3-5 years',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '150%',
              summary:
                'Maximum LTV is based on the loan amount\n\n< $20,000 up to 150% retail for car (additional 30% for insurance and warranties, total cannot exceed 180%)\n\n> $20,000 up to 130% retail for car (additional 30% for insurance and warranties, total cannot exceed 150%)\n\nNote:\nRecommended to use Redbook for LTV \nCan use Glasses Guide if valued higher',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Negative Equity can be financed up to a maximum of $4,000 and must fit within the standard Maximum \nAsset LVR.\n\nNote:\nNegative equity is unacceptable on Budget banded applicants or Motorcycle Loans',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full/Part Time: \nGLA Signed Privacy & Payslip <30 days old\n\nCasual:\n GLA Signed Privacy & Payslip <30 days old or non borrower declaration\n\nSelf Employed/Contract: \nGLA Signed Privacy & NOA no older than 18mth from end of the last financial year',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'No maximum number of pay advances.\n\nIf an Early Wage Access provider is evident on a customer’s bank statement/s within the last 30 days, we take circa 5% of the amount borrowed.\n\nIf an Early Wage Access provider is evident on a customer’s bank statement/s outside of the last 30 days, the expense will not be included in the serviceability calculations.',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider up to 3 active payday loans',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly\n\nFrequency is matched to the applicants payment cycle',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will accept Verimoto OR Olasio report\n\nPrivate seller is provided with a link from Verimoto/Olasio and needs to provide:\n\nClear copy of vendor Drivers License (front and back)\nSelfie photo holding ID to confirm identity\nPhoto of each side of asset (including front and back)\nPhoto of odometer\nPhoto of VIN plate \nPhoto of registration plate \nPhoto of interior (front and back)\nCurrent Registration Certificate\nClear PPSR (Verimoto will complete this)\nCurrent Payout Letter (if applicable)\n\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted.\n\nMust also provide: \nDigitally Signed private sale tax invoice \n\nNodifi to send Verimoto link & Private Sale Invoice to vendor',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Must be at least 12 months since initial drawdown\nApplicant must show good conduct  \nNo arrears at time of refinance',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Urban',
              summary: 'No. Loan Scenario Calculator will tell you before you submit application if accepted or not',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nOvernight Transfer\n\nBefore Loan Documents:\nTax Invoice from Dealership \n\nCertificate of Currency with "Green Light Auto Finance" listed as interested party\n\nProof of address if not noted correctly on drivers licence\n\n\nRequired For Settlement:\nAll documents signed and returned. \n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension\nAus Study\nBonus/Commission\nCarers Allowance\nChild Support (Private)\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFoster Care Payments\nFamily Tax A\nFamily Tax B\nIncome Protection\nIncome Support Bonus\nInterest/Dividends\nLarge Family Supplement\nMaternity Leave\nOverseas Income\nOverseas Pension\nOvertime\nParental Leave\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income\nSalary Sacrifice\n Self Funded Retirees\nSickness Allowance\nSingle Parenting Payment\nSuperannuation\nWidow Allowance",
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips. Employment letter/contract if on probation or new to employment\nSelf Employed: Most recent NOA & BAS. NOA to be no older than 18mths from the end of the lasy Financial Year\nRental Income: 2x most recent rental invoices OR current signed rental agreement\nCentrelink: Most recent Centrelink Income Statement, in conjunction with 3 months bank statements\n\nAll applications require a current copy of applicants credit file and minimum 3months bank statements via illion - Nodifi will send the applicant a link via SMS to complete this prior to submission \n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nFull/Part Time: GLA Signed Privacy & Payslip <30 days old\nCasual: GLA Signed Privacy & Payslip <30 days old or non borrower declaration\nSelf Employed/Contract: GLA Signed Privacy & NOA no older than 18mth from end of the last financial year',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '5 Tiers',
              summary:
                'Bronze - Must be in Green Zone banking conduct only \nSilver\nGold\nPlatinum\n\n Loan scenario calculator will do in 60 seconds and run our rules.',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Applicant will be graded at time of application',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Skilled and Permanant Visa Only',
              summary: 'Must be a PR or citizen, no temporary visas accepted',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Contracts',
          type: 'Broker Support',
          email: 'contracts@greenlightauto.finance',
          phone: '1300081488',
          position: null,
        },
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'settlements@greenlightauto.finance',
          phone: '1300081488',
          position: null,
        },
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'credit@greenlightauto.finance',
          phone: '1300081488',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Account Enquiries',
          type: 'Customer Support',
          email: 'payments@greenlightauto.finance',
          phone: '1300081488 (option 2)',
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'David Munn',
            type: 'Individual',
            email: 'david.munn@greenlightauto.finance',
            phone: '0468 573 158',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Bella Despot',
            type: 'Individual',
            email: 'bella.despot@greenlightauto.finance',
            phone: '0421 996 060',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Fabs Aria',
            type: 'Individual',
            email: 'fabs.aria@greenlightauto.finance',
            phone: '0422 950 028',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Fabs Aria',
            type: 'Individual',
            email: 'fabs.aria@greenlightauto.finance',
            phone: '0422 950 028',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Andrew Spotwood',
            type: 'Individual',
            email: 'andrew.spotwood@greenlightauto.finance',
            phone: '0422 570 709',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Andrew Spotwood',
            type: 'Individual',
            email: 'andrew.spotwood@greenlightauto.finance',
            phone: '0422 570 709',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Kish Nair',
            type: 'Individual',
            email: 'kish.nair@greenlightauto.finance',
            phone: '0422 136 868',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'GROW',
    logo: 'lender-logo-grow',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': null,
    facets: {
      commercial: [],
      consumer: [],
    },
    contacts: {
      'Broker Support': [],
      'Customer Support': [],
      Individual: [],
    },
    tags: null,
  },
  {
    name: 'Latitude',
    logo: 'lender-logo-latitude',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '156248349316',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
            unsecured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles\nMaximum 20 Years end of term\n\nMotorbikes\nMaximum 20 Years end of term\n\nCaravan, Camper Trailers, Motorhomes, Marine\nMaximum 17 Years end of term\n\nHorse Floats\nMaximum 12 Years end of term\n\n\nIf over the above age, workshop with your BDM',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'See Below',
              summary: 'Latitude can assist with new credit files, however, typically will require a 15% deposit',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary:
                "Motor Vehicles\nMotorbikes\nCaravans\nCamper Trailers\nMotorhomes\nHorse Floats\nBoats - must have a motor\nJetskis'",
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Any unpaid financial defaults \n\nAny previous poor repayment history with Latitude products',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'Not currently accepting balloon repayments.',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: 'Generally not required',
              summary:
                'Bank statements only required where an applicant has not had any active credit facilities in the last 24mths, as seen in their credit file.',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Bank statements only required where an applicant has not had any active credit facilities in the last 24mths, as seen in their credit file.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Any discharged bankruptcy must be off file (including Part IX',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n "Latitude Financial Services"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must not have any court actions recorded on credit file',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Maximum 7',
              summary:
                'More than 7 enquiries including the inital inquiry is and automatic system decline.\n\nApplication will need to have low LTV to overcome decline',
            },
            unsecured: {
              label: '< 7',
              summary: 'No firm guide, But Ideally no more than 7 recent enquiries on file',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'No minimum credit score, but credit score may affect gemstone profile.\n\nWill use Equifax One score',
            },
            unsecured: {
              label: 'Minimum 500',
              summary:
                'Equifax One Score\n\nFor AAA rate customer needs to be employed for min of 12mths, property owner & score of 770 min to qualify.\n\n For other rates credit score ideally has to be over 500 (can be just under) unless confirmable credit, asset backing or strong enough client.\n\nContact BDM to workshop if client is borderline on credit score',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'No Guide',
              summary: 'No guide provided, contact BDM if there are concerns',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Paid Financial Only',
              summary:
                'No unpaid defaults \n\nAdverse credit is discouraged, but may be considered on a case by case basis. This includes paid defaults and court judgments.',
            },
            secured: {
              label: 'Paid Only',
              summary:
                'No financial defaults. Non financial defaults under $1000\n\nAny Unpaid Default over $1000 is auto decline.',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'No',
              summary: 'Drivers Licence is not required',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Latitude have an early termination fee of $750 when the loan is paid out early.\n\nPlease note, this is for secured assets loans - please check the personal loan section for info on personal loan early termination fees.',
            },
            unsecured: {
              label: '$500',
              summary:
                'Variable rate product = No payout fees \n\nFixed rate product = $500 (not payable in last 3 months)',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'Emotors does not offer Electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time: \nMinimum 3 months\nWill look at continual employment\n\nPart time: \nMinimum 3 months\nWill look at continual employment\n\nCasual: \nMinimum 6mths - Anything less than 6mths may require bank statements \nApplicant must be working at least 20 hours per week\n**Industry Continuity is considered for borderline deals',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Minimum employment length requirements:\n\nFull time - Minimum 3 Months\nPart time - Minimum 3 Months\nSeasonal - Minimum 12 Months\nCasual - Minimum 12 Months',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Will provide first time lending',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Emotor will consider a first time lend, may require a 15% deposit depending on profile',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'No',
              summary: 'Not accepted, however will split expenses 50% using partner income self declaration',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 - $75,000',
              summary:
                'New to Latitude and less than an AA profile - $50k max lend\n\nIf loan is over $50,000, then will generally need to be secured\n\n**Please Note: In certain circumstances, lender can go to up to $200k secured, but requires a much stricter assessment process',
            },
            secured: {
              label: '$5,000 - $200,000',
              summary: '$5,000 - $200,000\n\nMaximum lend $30,000 for Grey Imports',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Latitude will fund for the following purposes:\n\nVehicle Purchase\n Debt consolidation\n Refinancing \n Vehicles including recreational \n Holidays \n Weddings and other life events\n Renovations\n Furniture\nSurgery (will not assist if it requires general anaesthetic)\nLegal Fees',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            unsecured: {
              label: '12-84 Months',
              summary: 'Loan periods between 12 and 84 Months in 12 month increments are acceptable',
            },
            secured: {
              label: '24 - 84mths',
              summary: 'Minimum 24 Months \nMaximum 84 Months\n\nMaximum term for Motorbikes is 60 Months',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '180%',
              summary: '180% on cars, caravans, motorbikes & Grey Imports',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Must fit within LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Can split living expenses 50% if spouse is generating an income\n\nNon-borrowing spouse income can be self-declared\n\nCan split mortgage 50% if there are 2 account holders',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'No cut and dry policy but not a great look. \n\nMay consider with good reason\n\nContact BDM to discuss applicants circumstances',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No recent enquiries',
              summary:
                'Will consider but enquiries will effect the profiling. \nGenerally do not like pay day lender enquiries in the last 6 months. \n\nDiscuss with BDM before submitting.',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Allows Applicants with existing payday loans\n\nWill lend when client has existing payday loan\nWill consolidate up to 4 payday loans (and up to 7 total loans)',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4\r\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly, Fortnightly & Monthly',
            },
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Weekly, Fortnightly & Monthly \n\nWeekly - Divide monthly payment by 4\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "If loan amount under $15,000 total NAF no inspection required\n \nOver $15,000:\nRedbook inspect\nState issued roadworthy\nFull mechanical inspection\n\nVendor to provide: \nDriver License\nBank Statement\nRegistration Papers.\n\nE-Motor Template Invoice to be used\n\nVERIMOTO can be used at our/customer's cost\n\nARMS LENGTH Sales - Not preferred but call head of credit to workshop\n\nLatitude no longer accept warranties for private sales",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'No',
              summary: 'Refinancing is not considered',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Remote',
              summary:
                "No postcode policy \nWill consider most applicants as long as there are bitumen roads at address. \n Can't do Aboriginal Communities with access restrictions.",
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'up to two missed repayments',
              summary:
                "Some missed payments are considered:\n\nMaximum of two 1's on credit file within the last 12 months\n\n Maximum of one 2 within the past 12 months\n\nIf a 2 is seen on file, then the application will go to underwriting\n\nIf a 3 is seen, its an AUTO KNOCKOUT",
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Up to two assets can be used as security',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Overnight Transfer',
              summary:
                'Settlement Funds Transfer:\nOvernight \n\nBefore Loan Documents:\nTax Invoice from acceptable supplier showing vehicle info, customer, dealer and ABN (Match the contract)\n\nProof of address if not noted correctly on drivers licence\n\n2 x personal reference, not residing with the applicant and not a party to the loan. Full name, address, contact phone number and relationship to applicant\n\nRequired For Settlement:\nComprehensive Insurance Policy showing Latitude Financial Services as the interested party. \n\nAll documents signed and returned. \n\nCustomer 1 x proof of current address to match address on the contract\n\nAll Debtor’s Names, Signatures & Addresses Match Docs Provided\n\nSigned & Witnessed Contract and Signed Proposal Form (TD # To Match)\n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealerships contact details so we can arrange to begin the final stages\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer\nOvernight Transfer\n\nBefore Loan Documents:\nID Verification completed using Latitude Biometrics – Link sent via SMS\n\nBanking Direct Debit Details\n\nPreferred start date & repayment frequency\n\nCertificate of Currency noting "Latitude Financial Services" as the interested party, if secured\n\nRequired For Settlement:\nAll documents signed and returned electronically\n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealership\'s contact details so we can arrange to begin the final stages.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension\nBonus/Commission\nCarers Allowance\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nFamily Tax A\nFamily Tax B\nIncome Protection\nOvertime\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income\nSalary Sacrifice\nSelf Funded Retirees\nSickness Allowance\nSingle Parenting Payment\nSuperannuation\nWidow Allowance\nWork Cover",
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips\nSelf Employed: Most recent ITR/NOA.  If this has been completed within 18 months, then this needs to be supplied.\nIf no Tax Return has been completed within 18 months of applicaiton, then an accountants letter stating income can be supplied (a template can be obtained from your Latitude BDM). The letter will be verbally confirmed with the accountant also.\n\nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement \n\nBank Statements will be requested in certain circumstances:\nApplications with no credit history, regardless of score\nRisk grade B-E with casual employment <6mths\nVariable rate loans with an interest rate > 18%pa\nFixed rate loans with an interest rate > 22%\nSome income types\nAfter reviewing initial application - any subprime enquiries on CRAA/overdue accounts on CRAA\n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSelf declared income - no payslips or proof of income needed',
            },
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\nMedicare Card\n\nProof of Income\nPAYG: 2x most recent and consecutive payslips\n\nSelf Employed:Self Employed: Most recent ITR/NOA.  If this has been completed within 18 months, then this needs to be supplied.\nIf no Tax Return has been completed within 18 months of applicaiton, then an accountants letter stating income can be supplied (a template can be obtained from your Latitude BDM). The letter will be verbally confirmed with the accountant also.\n\nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement \n\nBank Statements may be requested in certain circumstances:\nApplications with no credit history, regardless of score\nRisk grade B-E with casual employment <6mths\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSelf-declared income - no proof of income required',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '4 Tiers',
              summary: 'AAA\nAA\nA\nB',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will consider tier upgrades on a case by case basis. Will need to submit with upgrade request and liase with credit analyst',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            unsecured: {
              label: 'No',
              summary: 'Applicants on a Visa are not considered',
            },
            secured: {
              label: 'Expand to See More',
              summary: 'Will not assist temporary resident visa holders.',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Motor Loan Support',
          type: 'Broker Support',
          email: 'motorloanteam@latitudefinancial.com',
          phone: null,
          position: null,
        },
        {
          name: 'Broker Specialist Team',
          type: 'Broker Support',
          email: 'broker.specialists@latitudefinancial.com',
          phone: '1300783854',
          position: null,
        },
        {
          name: 'Credit + Post-Settlement',
          type: 'Broker Support',
          email: 'brokerpersonalloans@latitudefinancial.com',
          phone: '1800 035 902',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support - Personal Loans',
          type: 'Customer Support',
          email: null,
          phone: '1300973422',
          position: null,
        },
        {
          name: 'Customer Support - Asset Loans',
          type: 'Customer Support',
          email: null,
          phone: '1300137759',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Ian Eshwara',
            type: 'Individual',
            email: 'ian.eshwara@latitudefinancial.com',
            phone: '0401399127',
            position: 'Relationship Manager',
          },
          {
            name: 'Tom Hughes',
            type: 'Individual',
            email: 'tom.hughes@latitudefinancial.com',
            phone: '0403138320',
            position: 'Relationship Manager',
          },
          {
            name: 'Craig White',
            type: 'Individual',
            email: 'craig.white@latitudefinancial.com',
            phone: '0466349069',
            position: 'Relationship Manager',
          },
          {
            name: 'Christopher Emanuel',
            type: 'Individual',
            email: 'christopher.emanuel@latitudefinancial.com',
            phone: '0479188222',
            position: 'State Manager',
          },
        ],
        Queensland: [
          {
            name: 'Brendan Anderson',
            type: 'Individual',
            email: 'brendan.anderson@latitudefinancial.com',
            phone: '0449287364',
            position: 'State Manager',
          },
          {
            name: 'Ben Retter',
            type: 'Individual',
            email: 'ben.retter@latitudefinancial.com',
            phone: '0435327263',
            position: 'Relationship Manager',
          },
          {
            name: 'Andrew Simpson',
            type: 'Individual',
            email: 'andrew.simpson@latitudefinancial.com',
            phone: '0404076972',
            position: 'Relationship Manager',
          },
          {
            name: 'Joshua Dunmore',
            type: 'Individual',
            email: 'joshua.dunmore@latitudefinancial.com',
            phone: '0435361079',
            position: 'Relationship Manager',
          },
          {
            name: 'Sarah Robinson',
            type: 'Individual',
            email: 'sarah.robinson@latitudefinancial.com',
            phone: '0434 754 377',
            position: 'Relationship Manager ',
          },
        ],
        'New South Wales': [
          {
            name: 'Danielle Murray',
            type: 'Individual',
            email: 'danielle.murray@latitudefinancial.com',
            phone: '0403120491',
            position: 'Relationship Manager',
          },
          {
            name: 'Bevan Hall',
            type: 'Individual',
            email: 'bevan.hall@latitudefinancial.com',
            phone: '0434 757 065',
            position: 'Relationship Manager',
          },
          {
            name: 'Danielle Murray',
            type: 'Individual',
            email: 'danielle.murray@latitudefinancial.com',
            phone: '0403120491',
            position: 'Relationship Manager',
          },
          {
            name: 'Mathew Chaffey',
            type: 'Individual',
            email: 'mathew.chaffey@latitudefinancial.com',
            phone: '0403071382',
            position: 'Relationship Manager',
          },
          {
            name: 'Christopher Thomas',
            type: 'Individual',
            email: 'Christopher.thomas@latitudefinancial.com',
            phone: '0434757609',
            position: 'Relationship Manager',
          },
          {
            name: 'Amy Stachow',
            type: 'Individual',
            email: 'Amy.Stachow@latitudefinancial.com',
            phone: '0466409264',
            position: 'State Manager',
          },
        ],
        National: [
          {
            name: 'Sharon Forward',
            type: 'Individual',
            email: 'sharon.forward@latitudefinancial.com',
            phone: '0403721084',
            position: 'Broker Specialist Manager',
          },
        ],
        'South Australia': [
          {
            name: 'Nicole Salamaga',
            type: 'Individual',
            email: 'nicole.salamaga@latitudefinancial.com',
            phone: '0435190802',
            position: 'Relationship Manager',
          },
          {
            name: 'Christopher Emanuel',
            type: 'Individual',
            email: 'christopher.emanuel@latitudefinancial.com',
            phone: '0479188222',
            position: 'State Manager',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Bevan Hall',
            type: 'Individual',
            email: 'bevan.hall@latitudefinancial.com',
            phone: '0434 757 065',
            position: 'Relationship Manager',
          },
          {
            name: 'Danielle Murray',
            type: 'Individual',
            email: 'danielle.murray@latitudefinancial.com',
            phone: '0403120491',
            position: 'Relationship Manager',
          },
          {
            name: 'Mathew Chaffey',
            type: 'Individual',
            email: 'mathew.chaffey@latitudefinancial.com',
            phone: '0403071382',
            position: 'Relationship Manager',
          },
          {
            name: 'Christopher Thomas',
            type: 'Individual',
            email: 'Christopher.thomas@latitudefinancial.com',
            phone: '0434757609',
            position: 'Relationship Manager',
          },
          {
            name: 'Amy Stachow',
            type: 'Individual',
            email: 'Amy.Stachow@latitudefinancial.com',
            phone: '0466409264',
            position: 'State Manager',
          },
        ],
        'Western Australia': [
          {
            name: 'Amy Stachow',
            type: 'Individual',
            email: 'Amy.Stachow@latitudefinancial.com',
            phone: '0466409264',
            position: 'State Manager',
          },
          {
            name: 'Kim Cameron',
            type: 'Individual',
            email: 'kim.cameron@latitudefinancial.com',
            phone: '0403 085 902',
            position: 'Relationship Manager',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Liberty',
    logo: 'lender-logo-liberty',
    categories: ['prime', 'midprime', 'subprime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '72844922861',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                "AAA: \n> 3 years ABN & > 3 years GST\n\nAA: \n> 1 year ABN & > 1 years GST\n\nA: \nHome Owner & > 1 year ABN, GST registration not required\nOr\nRenter & > 2 year ABN & > 2 years GST\n\nB:\nHome Owner & > 2  years ABN, GST registration not required\nOr\nRenter &  2  years ABN, GST registration not required\n\nC: \n1 year ABN & GST registration not required\n\nStartup\nLiberty also have a 'Startup' Policy for new ABN's - please consult the Startup page for more information.",
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: '20 years End of Term',
              summary: '20 YEARS END OF TERM',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Motor Vehicles Only',
              summary: 'Motor Vehicles only\nNothing over 4.5gvm',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons only available for AAA and AA profiles:\n\n3 year term = 50%\n4 year term = 40%\n5 years term = 35%\n\nMax vehicle age at end of loan term with a balloon is 8 years',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged Bankruptcy',
              summary:
                'Liberty will look at Day 1 after discharge for Part 9 and 6 months after discharge for Part 10. \n\nRisk grade will depend on conduct since bankruptcy, but usually a B at best.\n\nConsult with BDM for further clarity.',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: 'Liberty Wont fund beauty Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'See More',
              summary: 'Interested Party to be listed as:\n\n"Secure Funding Pty Ltd"  \nor \n"Liberty"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 400',
              summary:
                "Guarantor's credit score affects risk grade:\n\nHomeowners:\nAAA - 750+\nAA - 600+\nA - 500+\nB - 400+\nC - 400+\n\nRenters:\nA - 600+\nB - 500+\nC - 400+",
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Defaults Considered',
              summary:
                'AAA & AA - No adverse credit history accepted\n\nA (homeowner) - Non-Financial Defaults > 12mths & <$1000\n\nA (renter) - No Adverse credit history and prior "A-rated" car loan >12mths\n\n B, C - Adverse credit history considered\n\nDepends on the defaults, Liberty are harder on financial defaults (mortgage, vehicle loan, credit card, personal loan etc), easier on non-financial (Telco, rates etc). \n\nLiberty place a big emphasis on conduct over the last 6 months, ie – any recent financial defaults or arrears, we will likely decline.\n\nAnything outside of the above guidelines can be workshopped with BDM',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Minimum 10% deposit is only required for Low Doc applications where the applicant is not asset backed.',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Doc \nAAA & AA - 2 years financials\nA, B, C - 2 years financials + 90 days bank statements\n\nFinancials must be accountant prepared',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'See more',
              summary:
                'AAA and AA (No Doc)\nNo docuemnts required\n\nA, B, and C (Lite Doc)\n90 Days bank statements required',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Bulk of the remaining interest only calculated at time of settlement varying from the original writing rate to the current market rate difference',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: "0.25% Discount for New or Used Plugin EV's",
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: "Liberty won't fund Grey Imports",
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors need to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: $100,000',
              summary:
                'Minimum and Maximum lend amounts are based on the applicants overall risk profile and application type, the lowest lend amount based on the combination is accepted.\n\n\nAAA applicant:\n$5,000 - $100,000 \n\nAA:\n$5,000 - $100,000 \n\nA:\n$5,000 - $80,000 \n\nB:\n$5,000 - $50,000 \n\nC:\n$5,000 - $50,000  (homeowner)\n$5,000 - $35,000  Max (Renter)',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 24 Months\nMax: 84 Months',
              summary:
                'Maximum loan term is based on the applicants risk tier\n\nAAA & AA:\n • Minimum 24 Months \n• Maximum 84 Months\n  \nA,B,C:\n• Minimum 24 Months \n• Maximum 60 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Full doc, low doc',
              summary:
                'Liberty offer a Self-dec product.\n\nThe customer can self declare Sales and profit for the last 12 months, and the deal must service based off these figures.\n\nPlease consult the Liberty Matrix PDF in the Liberty Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Max 150%',
              summary:
                'Maximum LVR is based on the applicants overall risk profile:\n\n\nAAA applicant:\n120%\n\nAA:\n150% \n\nA:\nHomeowner - 150%\nRenter - 100% \n\nB:\nHomeowner - 120%\nRenter - 90% \n\nC:\nHomeowner - 100%\nRenter - 80%',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'No',
              summary: 'Only one asset per loan',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: null,
              summary:
                'Yes\nAAA/AA profile require 2 payslips\nA/B/C profiles require 2 Payslips and 90 day bank statements\n\nCar allowance must be evident on payslip/employment contract\n\nTime in business equivelent to time with current employer to work out tiering.',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration\nPrivate sale invoice (Liberty have their own template for this)\nProof of bank account where funds will be transferred to\nPayout letter (if vehicle under finance)\n Photos of the vehicle\n\n\nNo inspection necessary.',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider Refinancing on a case by case basis.\nContact BDM to discuss options',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Not accepted',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Taxi And Rideshare not acceptable',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'No',
              summary: 'Liberty does not allow the asset to be brought back',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "Liberty won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Start up loans are only allowed for clients in Risk tiers AA & A who meet the following requirements:\n\n0-12M ABN registration\n12mths accountant prepared projections or cashflows + 90 days bank statements\nAsset Backed\n Same industry as previous PAYG \nGST registration not required\nWill base servicing on lower value of forecast or previous PAYG income\n\nPlease consult BDM to discuss before submission',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Warranties can be included',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Prefer 23+',
              summary:
                'Applicant must be atleast 18 years old to apply, however:\n\n18 - 23 years old\nMax Lend $35,000\n\n23+ years old\nMax lend up to $100,000',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: '20 Years at End of Term',
              summary: 'Maximum 20 years end of term',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'Liberty will consider credit files with scores of 300 and newly created files, but will need to have strengths to the application\n\nCan be workshopped with BDM',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Motor Vehicles \nCaravans \nSmall Trucks (up to GVM of 5T)',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Balloons available based on the applicant's risk tier and age of asset\nApplicant must meet the requirements of Drive or AA tiering\n\nNew - 2 year old vehicles:\n36 Month term - 50% max balloon\n48 Month term - 40% max balloon\n60 Month term - 30% max balloon\n\n2 years or older vehicles:\n36 Month term - 30% max balloon\n48 Month term - 20% max balloon\n60 Month term - No balloon allowed                                   Commercial – AAA & AA only, 3yr – 50%, 4yr – 40%, 5yr – 35%",
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'More than 1 credit related dishonour over 3 months\nDishonours on a payday loan payment\nUndisclosed payday loan\nOverdrawn amount greater than 2 days and over $50\nEvidence of problem gambling will all result in a DECLINE\nMore than 3 overdraws greater than 2 days and over $50, or more than 1 dishonour to scheduled non-credit providers MAY be DECLINED',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Bankruptcy must be discharged 6 months\nPart IX  must be discharged Day 1',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Secure Funding Pty Ltd" or "Liberty"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Allowed and does not have a set maximum that is an instant Knockout. \nWill look at both paid and unpaid court actions but will affect rate.',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Not Excessive',
              summary: 'Any enquiries in last 7 days will result in a verbal reference being done',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'Comprehensive Score used. Only 300 or above considered. For consumer, use the Pre-qualification tool under Calculators in Liberty IQ',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Any',
              summary:
                'Paid Defaults, no limits\n\nUnpaid defaults under 2 years old maximum of $4000\nUnpaid defaults over 2 years maximum $7000',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Drivers licence required',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Liberty's fee is indeterminable - there is no set exit fee or pro rata cost that you can work out - liberty will work it out at whatever point in the term it is",
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: "0.25% discount for New or Used Plug-In EV's",
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Full time:\nMinimum 3 months\n\nPart time:\nMinimum 3 months\n\nCasual:\n Minimum 6 months',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Liberty will consider a first time lend \n\nFirst time lend will be considered, max lend size will be based on the applicants age',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$10,000 - $100,000',
              summary:
                'Minimum Lend $10,000\n\n Maximum lend $100,000 for Drive applicants\nMaximum lend $75,000 for AA applicants\nMaximum lend $50,000 for A, B and C Applicants\n\nApplicants Under 23:\n Maximum lend $35,000 for Drive applicants\nMaximum lend $30,000 for AA applicants\nMaximum lend $25,000 for A, B and C Applicant',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24 - 84mths',
              summary:
                'Minimum 24 Months \nMaximum 84 Months\n\nIf applicant is A, B or C risk tier maximum loan term in 60 Months',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '150%',
              summary:
                'Maximum LTV is based on asset age and loan amount\n\nVehicle aged under 10 years:\nMaximum LTV of 150% Retail value \n\nVehicle aged over 10 Years:\n Maximum LTV of 150% trade average value\n\nLoan amount under $10,00:\nMaximum LTV of 120% Retail value \nExcludes Drive applicants\n\nNote:\n LTV is inclusive of all fees and charges',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'AAA applicants can have unlimited negative equity up to 150%\nAA applicant can have max 20% negative equity or $10,000 which ever is lower',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'x2 most recent and consecutive payslips',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: 'Any pay advance is an automatic knockout',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "May consider existing payday lend or inquiriy within last 6 months \nBank statements will be required \n\nApplicant can't have more than 2 payday loans",
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4\r\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Private seller must provide:\n\nSigned Invoice and Declaration\nPurchaser Vehicle Identification & Inspection Report\nClear copy of vendors Drivers' License \nCurrent Registration Papers \nPhotos of all Sides of the Vehicle \nLiberty may request a Roadworth Certificate",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Perfect payment history in last 6 months\n\nMust meet all other loan criteria',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Semi-Remote',
              summary: 'Contact BDM to discuss',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nOvernight Transfer\n\nBefore Loan Documents:\nTax Invoice from Dealership - please provide the dealership contact details\n\nProof of address if not noted correctly on drivers licence \n\nRequired For Settlement:\nComprehensive Insurance Policy showing "Secure Funding Pty Ltd" as the interested party. \n\nAll documents signed and returned. \n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealership\'s contact details so we can arrange to begin the final stages.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n \nAged Pension\nBonus/Commission\nCarers Allowance\nChild Support (CSA)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFamily Tax A\nFamily Tax B\nIncome Protection\nInterest/Dividends\nLarge Family Supplement\nMaternity Leave\nOverseas Income\nOverseas Pension\nOvertime\nParental Leave\nPartnered Parenting Payment\nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income\nSalary Sacrifice\nSelf Funded Retirees\nSickness Allowance\nSingle Parenting Payment\nSuperannuation\nWidow Allowance",
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n\nBank Statements:\nRequired on applications for B+, B and C profiles\n\nProof of Income\nPAYG: 2x most recent and consecutive payslips, bank statements required for B+, B & C profiles\nSelf Employed: Most recent Individual Tax return and Notice of Assessment OR a letter from accountant accompanied by 3 months bank statements\nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement \n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nx2 most recent and consecutive payslips',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '5 Tiers',
              summary:
                'Can be rate quoted in Liberty Loannet System - \n\nDrive\nAA\nA\nB \nC \n\nProfiling based on Residential Status, Credit History and Employment. Credit Enquiries will also impact qualifying for Drive (3+ "CREDIT" enquiries within 12 months would not qualify)',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider if applicant has confirmable credit',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Not accepted',
              summary: 'No Visas accepted with Liberty',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit and Settlements',
          type: 'Broker Support',
          email: 'assetfinance@liberty.com.au',
          phone: '131133',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '131133',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Cathy Spice',
            type: 'Individual',
            email: 'cspice@liberty.com.au',
            phone: '0434 338 593',
            position: 'BDM',
          },
          {
            name: 'Tristan Emanuel',
            type: 'Individual',
            email: 'temanuel@liberty.com.au',
            phone: '0434 338 594',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Atticus Connolly',
            type: 'Individual',
            email: 'nconnolly@liberty.com.au',
            phone: '0434 338 595',
            position: 'BDM',
          },
          {
            name: 'Jaden Head',
            type: 'Individual',
            email: 'jhead@liberty.com.au',
            phone: '0434 338 591',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Natalie Carey',
            type: 'Individual',
            email: 'ncarey@liberty.com.au',
            phone: '0434 338 592',
            position: 'BDM',
          },
          {
            name: 'Ben Seeley',
            type: 'Individual',
            email: 'bseeley@liberty.com.au',
            phone: '0434 338 596',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Michael Lu',
            type: 'Individual',
            email: 'mlu@liberty.com.au',
            phone: '0434 338 598',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Michael Lu',
            type: 'Individual',
            email: 'mlu@liberty.com.au',
            phone: '0434 338 598',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Michael Lu',
            type: 'Individual',
            email: 'mlu@liberty.com.au',
            phone: '0434 338 598',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Michael Lu',
            type: 'Individual',
            email: 'mlu@liberty.com.au',
            phone: '0434 338 598',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Brett Young',
            type: 'Individual',
            email: 'byoung@liberty.com.au',
            phone: '0434 338 597',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Macquarie',
    logo: 'lender-logo-macquarie',
    categories: ['prime', 'classification', 'industry'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Facility', 'Secured'],
    'box-folder-id': '156247121590',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary:
                'Streamline (No Doc) Policy  \n\nAll Assets\r\n12 months ABN and GST Registered minimum\n\n\nFull Doc Policy\n\nAll Assets\n24 months ABN and GST Registered minimum',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'The maximum asset age of term is 12 years and 11 months \n\nInternal Macquarie balloon/RV refinance\nCan be greater than 15yrs  end of term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary: "Motor Vehicles\nCars & SUV's\nUtes\nVans\nSmall/Medium Trucks <12 Tonne GVM",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for most asset types on the following loan terms:\n\n12-36 month term - 50%\n37-48 months - 40%\n49-60 months 30%\n\nWhere the loan term is greater than 60mths, no balloon payment is available.\nAny balloon <$5,000 must be paid out at end of term and is not eligible for balloon refinance with Macquarie. \n\nContact BDM to discuss options',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: 'Macquarie does not fund beauty equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Macquarie Bank',
              summary: 'Interested party to be listed as:\n\n"Macquarie Bank"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund classic vehicles',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No set limit',
              summary: 'Generally More than 3 in a short space of time will require an Explanation',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary:
                "‘Unacceptable’ credit report items\nUnpaid defaults (‘outstanding’ or paid within 30 days of application submission)\nPaid financial defaults \nCourt Action / Writ or Summons / Judgement\nDisqualified Directorships\nBankruptcy \nDeregistered Company\nStrike-off Action\nCompany under external administration\n\n'Unacceptable' credit items won't be considered.\n\n‘Adverse’ credit report items include:\nBureau Score less than 500\nPaid non-financial defaults \nPayday lender enquiries\nAny ‘Adverse’ items may be considered on a case-by-case basis and must be supported by an explanation from the client",
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary:
                'Small, PAID, non-financial default MAY be considered on a case by case basis, and with explanation from the client.\n\nBest to contact BDM to discuss before submssion.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary: 'Will be case by case basis, generally not needed if strong overall profile',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Last two years (where the most recent financial year end is less than 6 months old) \nFinancial Statements (Management* / Accountant prepared finalisedProfit and Loss and Balance Sheet).\nOR\nTax returns finalised(and NOAs for sole traders)\n\nThe two year requirement can be met even when the prior year is not a full year as long as comparative results between the years is available\n\nWhere the most recent financial year end is greater than 6 months old, then \nMost recent 1 year (Financials or Tax Return as above) no older than 18 months \nand either:\nManagement / Accountant prepared interim(at least 3 months part year to date) financial statements including Profit and Loss and Balance Sheet no more than 90 days old\nOR\nMost recent BAS Statement/s (minimum 3 months) within the current financial year no more than 90days old from period end date \nOR\nWritten or verbal confirmation from the Accountant that current year income / profit is in line with / no lower than as per the financials provided.\nOR\nThree months Transaction Statements no more than 30 days old from time of submission.\n\nWhere the most recent period is not finalised, then draft financials or tax returns can be provided, subject to an accountant’s written confirmation they will be unchanged when lodged or finalised.',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary:
                'No financial documentation requested as part of a No Doc application \n\nMacquarie can use the comprehensive reporting to check the conduct of a mortgage for a credit reference',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'A Present Value calculation using the discount rate set in the documents and taking into account the remaining number of payments and payment amount.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund exotic vehicles like Ferraris, Lamborghinis etc',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grey Imports Allowed',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'Director guarantees are required from all directors',
            },
          },
        },
        'interest-only-repayments': {
          'applicant-type': 'Commercial',
          name: 'Interest Only Repayments',
          data: {
            facility: {
              label: 'Yes - up to 3 years',
              summary: null,
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: $250,000',
              summary:
                'Low-Doc\nWhere applicant is a new customer, maximum lend for a no doc loan is $200,000\n\nIf existing Macquaire customer for >24 months, maximum lend for a no doc loan is $200,000\n\n\n\nFull-Doc\n$300,000 max lend\n\nBased on strength of application and financials/servicing',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan Term',
          data: {
            facility: {
              label: 'Up to 10 Years',
              summary: 'GSA Secured: 5 - 7 years\nProperty Secured: Up to 10 years',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 60 Months',
              summary: 'Minimum 12 Months \r\nMaximum 60 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No Doc',
              summary:
                'Macquarie offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Macquarie Guide for more information - a link to this can be found in the Macquarie Lender Resources folder.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '130%',
              summary:
                'A maximum LVR of 130% is acceptable. \nIn certain circumstances, LVR may be limited to 120%\n Private sales and refinances- Max 110%',
            },
          },
        },
        'lvr-practice-goodwill': {
          'applicant-type': 'Commercial',
          name: 'LVR - Practice Goodwill',
          data: {
            facility: {
              label: 'EBITDA or Recurring Revenue',
              summary:
                'EBITDAO - Up to 2 - 3 times OR\n50% of Annual Gross Fee Income\nLVR up to 60% of above valuation',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Yes, Macquaire will offer a Chattel Mortgage for a PAYG client when the asset is used for more than 50% work purposes.\n\nConfirmation may be requested to confirm this, from either the applicants employer, or accountant.',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: "Macquaire won't fund prime movers",
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if vehicle under finance)\nAsset Inspection (see below)\n\n\nDigital Asset Inspection Report by a Panel Digital Asset Inspector(Preferred)\nA Digital Asset Inspection Report must be completed by a panel digital asset inspector:\nVeriMoto\n\n\nWhere a digital inspection cannot be performed, the inspection is to be carried out by an approved panel inspector.\nAsset inspection reports can be physically completed by the panel of valuers or mercantile agents, including:\nPickles Auctions\nRedBook Inspect',
            },
          },
        },
        'purpose-business-growth': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Cash Flow\nGrowth Funding\nTech Investment\nCaptial Expenditure',
            },
          },
        },
        'purpose-debt-consolidation-or-restructuring': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Debt Consolidation &/or Restructuring',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Director Loans',
            },
          },
        },
        'purpose-investment-equity-release': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Investment Equity Release',
          data: {
            facility: {
              label: 'Individual Assessment',
              summary: null,
            },
          },
        },
        'purpose-mergers-acquisition': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Mergers & Acquisition',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition\nPractice Merger\nRent Roll Acquisition',
            },
          },
        },
        'purpose-purchase-owner-occupied-property': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchase owner occupied property',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Purchase/convert medical premises',
            },
          },
        },
        'purpose-purchasing-existing-medical-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing existing Medical Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-setting-up-new-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Setting up New Practice',
          data: {
            facility: {
              label: 'Rarely',
              summary: 'New Business Establishment',
            },
          },
        },
        'purpose-succession-planning': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Succession Planning',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Employee Buy In\nPartner Exit\nShareholder Restructure',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Mid-Term\nFull-doc only\nThe Rationale for refinancing must be clearly understood and documented\nThe customer must derive a benfit from the midstream refinance (not limited to reduced repayments)\nCredit contract being refinanced must have more than 12 months remaining\nAccount conduct must be satisfactory\n\nContact BDM to discuss options\n\nBalloon Refinance\nAvailable on loans with a balloon due within the next 12 motnhs\nAccount conduct must be satisfactory\nCan be eligible under Low Doc application dependent on customer profile',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Currently, excluded industries are:\nAlcohol\nTobacco\nFirearms\nExplosives\nAdult Services\nNuclear\nCoal\nCannabis\nGambling\nMilitary',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Maquarie will accept sale and buyback, with the following conditions:\nFull Doc Only\nPurchase must be within 3 months of application\n Maximum LVR is 110%',
            },
          },
        },
        'security-corporate-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Corporate Guarantees',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to group corporate structure',
            },
          },
        },
        'security-directors-personal-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Directors Personal Guarantees',
          data: {
            facility: {
              label: 'Joint & Several',
              summary: null,
            },
          },
        },
        'security-fixed-charge-over-equipment': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Fixed Charge over Equipment',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-freehold-property-commercial': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Commercial',
          data: {
            facility: {
              label: 'LVR up to 70%',
              summary: null,
            },
          },
        },
        'security-freehold-property-residential': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Residential',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-gsa': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - GSA',
          data: {
            facility: {
              label: 'Fixed & Floating Charge',
              summary: null,
            },
          },
        },
        'security-key-person-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Key Person Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'security-keyman-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Keyman Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "Macquarie won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: "Macquarie don't offer startup loans",
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Not an auto knockout, contact BDM to workshop',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'See More',
              summary:
                'Macquarie will lend or lease where the applicant is on working visa and require:\nA copy of the passport and visa must be obtained including the visa type, work and any earning restrictions and visa end date. \nVisa expiry date must be after applicationterm expiry\nLoan must be fully amortised',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: 'Warranties are not able to be included',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 18+',
              summary:
                'Applicant must be atleast 18 years old to apply. \n\nAged 18 - 20\nMaximum amount financed $40,000\n\nAged 21 -24\nMaximum amount financed $50k\n\n• Where any applicant is older than 65 years, an assessment is made on a case-by-case basis to ensure income is ongoing for the life of the loan. \n\n• Where an applicant has indicated retirement before the end of the loan, then a further enquiry is required to confirm retirement plans how the applicant plans to service through the loan term.',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Maximum 12 years at end of term years \n\nIncludes assets with an asset age at end of term of 12 years and 11 months.\n\nInternal Macquarie balloon / RV refinance\r\nThe Maximum Asset Age at end of term can be greater than 15 years.',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Macquarie will accept new credit files',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: "Cars and SUV's\nUtility vehicles\nVans",
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons are available on 12-60 month loan terms. \n\n12-36 month term - 50% max balloon\n37-48 month term - 40% max balloon \n49-60 month term - 30% max balloon',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Generally not required, unless:\r\n\r\nThere are inconsistencies with application and other information\r\nAny undisclosed liabilities \r\nVerification of regular income, and/or confirm good repayment history (where applicable - on request)\r\nExpenses/Liabilities (e.g rent transactions and declared $0 rent ot declared lower rent than verified rent) \r\nIdentifying instances of overdrawn balances (however, nothing this should be considered in conjunction with other information available)\r\n\r\nBank statements must be a continuous period of 3 months, dated within 1 month from date of reciept. Will accept transaction listings',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Discharged bankrupt must be off file (Including Part IX)',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income and cannot exceed 50% of total acceptable income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Macquarie Bank"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Unacceptable',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Maximum 3',
              summary:
                "Explanation to be provided for all credit enquiries in the last 12 months\n\nWill look at full credit application history, \nDoes  not like payday lender enquiries\nDoesn't like being 3rd choice lender. Wants to be first option",
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary:
                'If under 500 - not within their guidelines.\n \n500 is typically considered a weak profile and they will want 3 months of bank statements. However, would need to be some very strong points to the application to do a score this low \n\nThis will be a 50-50 deal as <500 is classed as adverse in policy \n\nThey use Veda 1.1 score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary: 'Paid NON-Financial ONLY\n\nNeed good explanation',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'A learner driver cannot be the sole applicant on the loan \n\nWill not accept international full licenses if they have an Australian Learners permit',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Macquarie charge $750 for early termination, which reduces evenly per month to nil at the end of the loan term.\n\nPlus\n\n$50 admin fee',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'Macquarie does not offer electric vehicle discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Full time:\nNo minimum as long as 2 of 3 provided – contract, payslip, verbal employ reference\n\nPart time:\nNo minimum as long as 2 of 3 provided – contract, payslip, verbal employ reference\n\nCasual:\n 6M if full time hours , 24M if part time hours) 6 months minimum but we’re not really looking for casual. Casual income not scaled back\n\nOther Income:\nNew to Job -  Signed Employment contract, payslip or verbal employment reference\n\nDirectors' PAYG income from their company - Where the applicant is a director with <20% shareholding in the company that pays them their primary source of income, can verify with  PAYG income verification requirements",
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Macquarie will consider first time lends\n\nAges 18-20 - Maximum amount financed is $40k\nAges 21-24 - Maximum amount financed is $50k',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$10,000 - $250,000',
              summary:
                '$10,000 - $250,000\n\nMaximum lend $50,000 for applicants Under 25\n\nMaximum lend $40,000 for applicants Under 21',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '12 - 84mths',
              summary: 'Minimum 12 Months \nMaximum 84 Months\n\nTerms available in 1 month intervals',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Max 130%',
              summary:
                'Maximum LTV of 130% Retail value for dealer sales \nIn certain circumstances, Macquarie may determine that the maximum LVR will be 120%\n\nMaximum of 110% for private sales',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Must fit within LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Will use non-borrowing spouse to offset household expenses capped at the level of the applicant's income\n\nNeed to declare full assets, liabilities & expenses \n3 years employment history required\nx2 most recent payslips required\nNon Borrowing Spouse declaration to be signed \n\nIf co-applicant, both applicants must have a substantial benefit in entering the loan through co-use of the asset. Needs to be added to submission notes.",
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: 'Any pay advance is an automatic knockout',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No',
              summary: 'Any payday loans or applicants with payday inquiries will almost certainly be declined',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Fortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'M / F',
              summary: 'Monthly\nFortnightly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Vehicle must be VERIMOTO verified \n\nPrivate seller is provided with a link from Verimoto/Olasio from Nodifi and needs to provide:\n\nClear copy of vendor Drivers License (front and back)\nSelfie photo holding ID to confirm identity\nPhoto of each side of asset (including front and back)\nPhoto of odometer\nPhoto of VIN plate \nPhoto of registration plate \nPhoto of interior (front and back)\nCurrent Registration Certificate\nClear PPSR (Verimoto will complete this)\nCurrent Payout Letter (if applicable)\n\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted.\n\nMust also provide: \nSigned private sale tax invoice \n\nLMG to send Verimoto link & Private Sale Invoice to client',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Case by Case',
              summary:
                'Refinacing considered on a case by case basis\n\nWIll only consider when clients are in the last 12 months with a balloon. \n\nNeed perfect payment history.',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Remote',
              summary:
                'Considered on a case by Case basis  \nCan do if long term employed and employer willing to do novated lease',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nReal Time Funds Transfer can be requested when sent for settlement, however, if too late in the day (after 3pm), funds will  be transferred overnight\n\nBefore Loan Documents:\nTax Invoice/Private Sale Documents\n\nRequired for Settlement:\nSigned Loan Documents - DocuSign Available - If Wet-Sign, Macquarie requires ALL documents to be scanned and returned in the same format\n\nCertificate of Currency noting "Macquarie Bank" as the interested party. Must be a valid policy active from date of desired settlement, be held for market value and note VIN.\n\nCorrect address must be noted on Drivers License, otherwise they will request the cover page of their bank statement and complete a verbal employment check before settlement\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Allows the following income types to be considered for supplimental income:\n\nBase Income - 100%\nCasual Income - 100%\nSecond Job - 100% (BAU tenure requirements must be met)\nOvertime - 100% (Must be verified as regular and consistent)\nCommission or Bonus - 100% (Must be verified as regular & consistent)\nSeasonal Income - 100% (Confirmed as regular,ongoing & evidenced)\nCar Allowance - 100% \nShift Allowances - 100% (Condition of employmentand industry standard)\nOther allowances - 100% (subject to condition of employment)\nSalary Sacrifice - 100% - see Macq guidelines for conditions\nParental Leave income (employer or gov) - 100% - see Macq guidelines for conditions\nRental Income - 70%\nGovernment Benefits must be regular and ongoing through the term of the contract. Eligible govt benefits include:\nAge Pension and Pension Supplements\nCarer Payment\nCarer Allowance\nChild Care Reabtes\nVeterans Affairs Pension\nFamily Tax A & B\nDisabilitiy Support Pension\nRent Assistance\nRemote Area Allowance\nDVA Pension\n*Government payments must not exceed 50% sum of total acceptable income\n\n\nhttps://www.macquarie.com.au/assets/bfs/documents/broker/asset-finance-introducer/macquarie-asset-finance-credit-guidelines.pdf',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips\nRental Income: Most recent rental statement (no older than 60days old) OR executed lease agreement showing rent amount, commencement date and termination date\nCentrelink: Most recent Centrelink Income Statement \n\nSelf Employed\nWhere the most recent financial year end is less than 6mths old - Last 2 years financial statements OR Finalised tax returns (NOA's for sole traders)\n\nWhere the most recent financial year end is greater than 6mths old - Most recent 1 year financials or tax return\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nMacquarie Non-Borrowing Spouse Privacy Consent Form - HANDSIGNED\nFull employment & residential history \nFull assets & liabilities \nx2 most recent & consecutive payslips",
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: 'No Tiering',
              summary: 'No Tiering - ONLY internal grading',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: "Macquarie don't have a tiering system",
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'We will lend or lease where the applicant is on working visa and require:\n\r\n• A copy of the passport and visa must be obtained including the visa type, work and any earning restrictions and visa end date.\r\n• Visa expiry date must be after application term expiry\r\n• Loan must be fully amortising (Excluding Novated Lease).',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Introducer Support Team',
          type: 'Broker Support',
          email: 'introducersupport@macquarie.com',
          phone: '1800005046 (Option 1)',
          position: null,
        },
        {
          name: 'Settlements Enquiries',
          type: 'Broker Support',
          email: 'leasingsettlements@macquarie.com',
          phone: '1800005046 (Option 2)',
          position: null,
        },
        {
          name: 'Connect NSW',
          type: 'Broker Support',
          email: 'brokerassetfinancensw@macquarie.com',
          phone: '1800104371 (Option 1)',
          position: null,
        },
        {
          name: 'Connect QLD,VIC,WA,SA',
          type: 'Broker Support',
          email: 'brokerassetfinance@macquarie.com',
          phone: '1800104371 (Option 2)',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Client Experience',
          type: 'Customer Support',
          email: 'leasingcustomerservice@macquarie.com',
          phone: '1800005046 (Option 3)',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Nick Beverley',
            type: 'Individual',
            email: 'nick.beverley@macquarie.com',
            phone: '0417 472 522',
            position: 'National Sales Manager',
          },
        ],
        'New South Wales': [
          {
            name: 'Magdalena Lapcevic',
            type: 'Individual',
            email: 'Magdalena.lapcevic@macquarie.com',
            phone: '0447 582 264',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Magdalena Lapcevic',
            type: 'Individual',
            email: 'Magdalena.lapcevic@macquarie.com',
            phone: '0447 582 264',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Guy Shepherdson',
            type: 'Individual',
            email: 'Guy.sheherdson@macquarie.com',
            phone: '0417 828 454',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Guy Shepherdson',
            type: 'Individual',
            email: 'Guy.sheherdson@macquarie.com',
            phone: '0417 828 454',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Mitchell Mott',
            type: 'Individual',
            email: 'Mitchell.mott@macquarie.com',
            phone: '0404 495 812',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Mitchell Mott',
            type: 'Individual',
            email: 'Mitchell.mott@macquarie.com',
            phone: '0404 495 812',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Matt Glenn',
            type: 'Individual',
            email: 'Guy.sheherdson@macquarie.com',
            phone: '0404 828 454',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Matt Glenn',
            type: 'Individual',
            email: 'Guy.sheherdson@macquarie.com',
            phone: '0404 828 454',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'METRO',
    logo: 'lender-logo-metro',
    categories: ['prime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured'],
    'box-folder-id': '120330730827',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary:
                'Minimum ABN registration requirements are based on asset and loan product required\n\nFull-Doc\nABN Needs to be 24 months - if less than 24 months, workshop with BDM\n\nVehicle Streamline:\nABN and GST registered for 2 Years\n\nBalloon/Residual Refinance Streamline: \nABN and GST registered for 2 Years\n\nWheeled Equipment Streamline:\nABN and GST registered for 2 Years continuously\n\nReplacement Streamline:\nABN Registration\nCurrent GST registration\nDoes not need to be 24 months\n\nOther Equipment streamline:\nABN and GST registered for 2 Years continuously',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Low Doc Applications: \nMaximum 12 years at End Of Term for  commercial vehicles, trucks <12T GVM, trailers and other wheels. \n\nFull Doc Applications: \nMaximum of 15 years at end of term for Trailers and Other wheels\n\nOther Equipment Streamlined Product:\nNo older than 3 years',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Primary \nTrucks and Prime movers\nTrailers\n Caravans\nMotor Vehicles\nEarthmoving Equipment\nYellow Goods\nMaterial Handling Equipment\n\nSecondary\nTools of the Trade \nAgricultiural & Forestry Equipment \nManufacturing & Workshop Equipment\n Earthmoving & Construction Equipment  \n\nIf asset not listed, please refer to your BDM',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for most asset types \n\nWill consider up to 5 years 35% is acceptable. \nGenerally will accept Balloons for up to 5 years at 30%\n\nAssessed on a case by case basis depending on strength of applicant.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: 'Metro does not fund Beauty Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Metro Finance',
              summary: 'Interested Party to be listed as:\n\n"Metro Finance"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund classic vehicles',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nNo payday Loans within 6 months\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'No minimum score however will ask re recent enquiries.',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary:
                'Financial Defaults not considered. \n\nPaid & Non Paid non-financial defaults - YES up to $1000',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Various Minimum deposit requirements depending on the asset type or applicants assets:\n\nHomeowner no deposit\nMinimum 20% deposit requried for motor vehicles \nMinimum 30% deposit for Trucks, Trailers and Other Wheels \nNon-property owners require a 30% deposit for Streamlined property.\n\n\nWill accept property in spouses name for up to $75,000',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '2 years Accountant prepared Financials or Tax Returns (Trust, Company, Parntership)\n2 years Individual Tax Returns & Notice Of Assessment for all individuals  \nCommitment Schedule',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No financial documentation requested as part of a No Doc application \n\n12 months of loan statements, or 12 months of mortgage statements required for credit reference',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'No Guide',
              summary: 'No set policy for early payout fees.\nContact BDM to discuss.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will fund exotic vehicles like Ferraris, Lamborghinis etc\n\nConfirm with BDM prior to submission',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grey Imports Allowed',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors and > 25% shareholders',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: $400,000',
              summary:
                'Minimum and Maximum lend amounts are based on the application type \n\nFull Doc:\n$5,000 - $500,000 (max $1,000,00 exposure)\n\nLow Doc:\n$ 5,000 - $150,000  (max $400,000 exposure in 12 month period, max $600,000 exposure in 24 months with good history)\n\nSpouse Backed Property\n$5,000 - $150,000\n\nNon-Property backed \n(Motor Vehicles only) - Up to $100,000\n30% deposit required. Dealer sale only.',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 24 Months\nMax: 60 Months',
              summary: 'Minimum 24 Months \r\nMaximum 60 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No Doc',
              summary:
                'Metro offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Metro Matrix PDF in the Metro Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '110%',
              summary:
                'Generally only accepts a maximum of 110% LTV of Retail Value (Glasses Guide)\n  Has some capacity to add up to an additional 10%.\n\nContact BDM to discuss applicants circumstances',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label:
                'Yes\n\nEither 2x Payslips, employment contract or latest Tax Return showing vehicle use\nEmail from accountant confirming over 50% predominant business use\nCar allowance evident on payslips/contract',
              summary:
                'Either 2x Payslips, employment contract or latest Tax Return showing vehicle use\nEmail from accountant confirming over 50% predominant business use\nCar allowance evident on payslips/contract',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Metro will fund Prime Movers, under FULL DOC ONLY.',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Metro Require:\n\nRegistration Papers \nTax Invoice from seller to be signed. \nAML requirements\nOriginal Invoice is only required if goods are not registerable.\n\nRemote Video Assessment (RVA) will be pre-selected  in the metro portal for any assets requiring an inspection\n\nEven on Sale and Buyback, the introducing Metro Accredited broker can complete Inspection Form',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Last 12 months of Balloon Refinancing = YES\n\nMID TERM: \nNEEDS to be a good reason, Not just to expand the loan term, high interest rate, etc. Full financials required\n\nLow Doc / Streamlined Product:\nWill refinance Balloon/Residual motor NO LIMIT\nWheeled equipment up refinance up to 50K.\n\nContact BDM to discuss options',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'May consider Repairable write-offs.\nContact BDM to discuss',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Non-Eligible Assets:\nFixtures and fittings \nIT,AV, Telephone, & printing \nRetail\n Mining Intangible Assets\n Drones\n Health/Beauty/Fitness/Gym Equipment \nScaffolding \nKitchen \nSpray Boothes \nTelephone Systems \nSolar \nAir Conditioning Units & Ducting \nCoffee Machines \nSafes & Strong Rooms',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Yes\n\nHas to be under 6 months since purchase, NO LOW DOC has to be a Full Doc loan\n\nNO Sale and Buyback on Other Wheels Goods',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'If spouse owns property, Metro require rateable credit reference of similar lend size to proceed',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Metro will only lend to a client with a new ABN if their PAYG income in the same inductry is continuing to support the loan.\n\nEg, if the client is currently working in landscaping, and has setup an ABN to do work on the weekends in their own side buisness, Metro will support this.',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will consider if:\nFull Doc\n30% deposit\nProperty Owner\nMax 3 year term',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund GAP and Warranty up to 10% of purchase price',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Min 18 years old',
              summary: 'Applicant must be at least 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: '15 years old at End Of Term',
              summary: 'Up to 15 years old at End Of Term',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'No minimum, however, first time lends are capped at $40,000',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Motor Vehicles Only',
              summary: 'Motor Vehicles Only',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Expand to see more',
              summary:
                '2 year Term: Max 65%\n3 year Term: Max 55%\n4 year Term: Max 45%\n5 year Term: Max 35%\n6 year Term: Max 0%\n7 year Term: Max 0%\n\nTier 3 customers cannot have a balloon',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to see more',
              summary: 'Only required for tier 3 applicants.',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Current bankrupts, or bankruptcy on file not acceptable',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Metro Finance',
              summary: 'Interested Party to be listed as:\n\n"Metro Finance Pty Ltd"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No more than 2x Telco & utility court actions. Less than $1,000 for each.\n\nMust be paid, or satisfactory proof of payment provided prior to settlement.\n\nApplicants with any financial related court actions, for any amounts, whether paid or otherwise will not be accepted',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary: 'Policy is purely based on Credit Score',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary: 'Minimum 500',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No more than 2x Telco & utility defaults. Less than $1,000 for each default.\n\nMust be paid, or satisfactory proof of payment provided prior to settlement.\n\nApplicants with any financial defaults, for any amounts, whether paid or otherwise will not be accepted.',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Expand to see more',
              summary: 'Learner, P1, P2, and Full Licence holders accepted',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '$880 if paid in the first 12 months, then pro-rate over the remaining term',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Time and Part Time\nMust be outside of probation.\n\nCasual:\nMetro will only lend to casual employees if they have had, at a minimu, 12 months in the role. Where an applicant has been employed in a casual position for less than 12 months, but hasd long term casual employment history in the same industry and at similar income levels, Metro can consider on a case by case basis.',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'For all first time lends, will need to see evidence of savings history and general financial position by obtaining 3 months bank statements.\n\nFirst time lends are defined as:\n• No previous finance greater than $5000 payable in fixed instalments; and\n•Under 25 years of age',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$5,000 - $250,000',
              summary:
                'General Customers\n$5,000 - $250,000\n\nFirst time lend\n$40,000\n\nLearner Driver\n$35,000\n\nTier 3 customers\nMax $50,000\n\n\nMaximum total Exposure to Metro cannot exceed $300,000',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '12 - 84 months',
              summary: '12 - 84 months',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Tier 1\nMax LVR 140% for dealer sale, and 130% for private sale\n\nTier 2\nMax 130% for all vehicles\n\nTier 3\nMax 110%',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Up to 10% of the proposed vehicles purchase price',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Metro will consider income earned by a non-applicant spouse or partner, provided that;\n\nWe only allow the notional allocation of a portion of the spouse or Partner's income which does not exceed either 100% of the borrower's income OR the spouse or partner's full income, whichever is lower.\n• The HEM income band is adjusted to account for joint household income\n• The income must be positively verified via standard income assessment procedure",
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: "Customer can't have any payday advance enquiries within the last 12 months",
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No',
              summary: "Customer can't have any payday lender enquiries within the last 12 months",
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4.33\n\nFortnightly - Divide monthly payment by 2.16',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F / M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Metro Require:\n\nRegistration Papers \nTax Invoice from seller to be signed. \nAML requirements\n\nRemote Video Assessment (RVA) is also required, this will be pre-selected  in the metro portal',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Balloon and Mid-term refinances are acceptable, with acceptable reason',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Tier 1 and Tier 2 considered if remote location. Best to discuss with BDM prior to submission if any concerns regarding the customers location.',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Coming Soon',
              summary:
                'Settlement Funds Transfer:\nReal Time transfer - 3 payments per day, if it misses last payment, then will be in first payment run the following day.\n\nBefore Loan Documents:\nTax Invoice from Dealership or Private Sale documents\n\n\nRequired For Settlement:\nAll documents signed and returned. Loan Contracts can signed electronically, link sent to client via the lender portal once all credit conditions are satisfied.\n\nCertificate of Currency with "Metro Finance" listed as interested party (only required when Asset Purchase Price is over $100k)\n\nID verification done via Biometrics, a link will be sent to the client to complete this.\n\nCommission Invoices required to be uploaded for Brokerage and Origination Fee\n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'The following types of supplemental income are allowable:\n\n• Dept of Veterans Affairs (DVA) Pension\n• Disability support pension\n• Family tax A and B\n• Veterans Affairs Pension\n• Child Care Rebates\n• Age pensions and pension supplements\n\nSuperannuation income: 70%\nother investment income: 70%\nRental Income: 75% Gross\nCommissions/Bonus: 75%',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'All Tiers\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips. Employment letter/contract if on probation or new to employment\nSelf Employed: Most recent NOA & BAS. NOA to be no older than 18mths from the end of the lasy Financial Year\nRental Income: 2x most recent rental invoices OR current signed rental agreement\nCentrelink: Most recent Centrelink Income Statement, in conjunction with 3 months bank statements\n\n\nTier 3\nIn addition to the above, last 90 days Illion bank statements',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '6 Tiers',
              summary:
                'Propert Owner\n\nTier 1\nEquifax 750+\n\nTier 2\nEquifax between 600-750\n\nTier 3\nEquifax between 500-600\n\n\nNon-Property Owner\n\nTier 1\nEquifax 800+\n\nTier 2\nEquifax 650-800\n\nTier 3\nEquifax 500-650',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Expand to see more',
              summary:
                'Upgrades are available for Boarders.\n\nAll boarders are automatically tier 3, however:\n• Those who meet the required credit score and can evidence $25k in savings will be upgraded to Tier 2\n• Those who meet the required credit score and can evidence $50k in savings will be upgraded to Tier 1',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Expand to see more',
              summary: 'Acceptable Visa types:\n124\n132\n186\n187\n189\n457\n482\n858\n887\n888\n890',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'settlements@metrofin.com.au',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Business Loans Contact',
          type: 'Customer Support',
          email: 'mymetro.business@metrofin.com.au',
          phone: '1300362627',
          position: null,
        },
        {
          name: 'Consumer Loans Contact',
          type: 'Customer Support',
          email: 'mymetro@metrofin.com.au',
          phone: '1300696387',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Mark Hoban',
            type: 'Individual',
            email: 'mark.hoban@metrofin.com.au',
            phone: '0476 809 283',
            position: 'BDM',
          },
          {
            name: 'Jessica Clarke',
            type: 'Individual',
            email: 'jessica.clarke@metrofin.com.au',
            phone: '0429 531 170',
            position: 'BDM',
          },
          {
            name: 'Justin Gilbert',
            type: 'Individual',
            email: 'JJustin.gilbert@metrofin.com.au',
            phone: '0428720267',
            position: 'BDM - Commercial',
          },
        ],
        Victoria: [
          {
            name: 'David Ashman',
            type: 'Individual',
            email: 'david.ashman@metrofin.com.au',
            phone: '0404 043 945',
            position: 'BDM',
          },
          {
            name: 'Craig Fraser',
            type: 'Individual',
            email: 'craig.fraser@metrofin.com.au',
            phone: '0428 609 489',
            position: 'BDM',
          },
          {
            name: 'Paula Kokkoris',
            type: 'Individual',
            email: 'paula.kokkoris@metrofin.com.au',
            phone: '0419 251 231',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'David Ashman',
            type: 'Individual',
            email: 'david.ashman@metrofin.com.au',
            phone: '0404 043 945',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Craig Fraser',
            type: 'Individual',
            email: 'craig.fraser@metrofin.com.au',
            phone: '0428 609 489',
            position: 'BDM',
          },
        ],
        National: [
          {
            name: 'David Hall',
            type: 'Individual',
            email: 'craig.fraser@metrofin.com.au',
            phone: '0428 609 489',
            position: 'BDM - Novated',
          },
        ],
        Queensland: [
          {
            name: 'Chris Bernard',
            type: 'Individual',
            email: 'chris.bernard@metrofin.com.au',
            phone: '0476 782 490',
            position: 'BDM',
          },
          {
            name: 'Brent Potts',
            type: 'Individual',
            email: 'brent.potts@metrofin.com.au',
            phone: '0437726243',
            position: 'BDM - Commercial',
          },
        ],
        'Western Australia': [
          {
            name: 'Ainsley Goncalves',
            type: 'Individual',
            email: 'ainsley.goncalves@metrofin.com.au',
            phone: '0447 058 745',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Moneyplace',
    logo: 'lender-logo-moneyplace',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '72528868185',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'More than 5 dishonours on 90 days bank statements \n\nCredit repair or debt management on bank statements\n\nMore than 2 active paydays\n\nUnder 300 credit score\n \n Applicant earning less than $20k gross p.a from employment\n\nMore than 5% of income used on gambling transactions',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: '< 5 Dishonors',
              summary:
                'Prefer to see good basic overall conduct on the bank statements.\n\nMust have own bank account that shows receipt of income\nPrefers no dishonours \nNo overdrawn accounts \n No other loans taken out within past 90 days \n 5 or more dishonours will result in an atuomatic decline\nNo payments to collections companies on banks statements, unless evidence to show arrangement is with another party (e.g partner, child)\n\nApplication may still be considered if the above is not met, Contact BDM to workshop',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            unsecured: {
              label: '< 10',
              summary: "No rule around this, is all dependant on Comp score. \n\nQuote doesn't leave mark on file",
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Moneyplace use an internal scoring system, to determine an indicative rate for borrowers.\n\nThe following table can be used as a guide to what you can expect with the new scorecard, though it cannot be used to accurately predict an applicant’s rate:\n\nGrade   Average Equifax Comprehensive score (approx.)    \nA - Excellent  760    \nB - Very good  630    \nC - Good  580    \nD - Average  500    \nE - Ordinary  440',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: '40-65%',
              summary:
                'Depending on risk profile, gross income should not exceed 40%-65% of total unsecured personal loan balances',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Paid defaults older than 12 months are considered. \n\nPaid Defaults Within 12 months of open account with perfect Repayment History information (RHI) are considered\n\nUnpaid non-financial must be over 18mths old with clean payments on CRA in last 12mths\n\nUnpaid financial defaults are not accepted',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'No early payout fees',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Minimum employment length requirements:\n\nFull time - Minimum 3 Months\nPart time - Minimum 6 Months\nCasual - 12mths minimum\nSelf Employed - Minimum 18 months of trading\n Contract - will be assessed on a case by case basis\nProbation period OK',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Will provide first time lending\n\nCredit file needs to be atleast 18 mths old',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'No',
              summary: 'Joint Applications are not accepted',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 - $80,000',
              summary:
                'Loan amounts between $5,000 - $80,000 are acceptable\n\nUnsecured loans $50k+ must have below requirements:\n• Asset-backed client, current address for last 2yrs\n• Full-time employed min 2 yrs\n• Clean repayment history over the 12 months. No new lending in the last 6mths \n\nAlong with Min Gross income as below:\n• $95pa for $60k loans\n• $110pa for $70k loans\n• $125pa for $80k loans',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Loan can be used for the following purposes:\n\n Debt consolidation\n Home improvements\n GAP finance\n New or used vehicles\n House furnishings\n Education expenses\n Dental expenses\n Medical expenses\nTravel\nBusiness purpose only for asset purchase, No start ups\nLimites appetite for business purposes. We fund plant and equipment for existing businesses trading 18+ months. Excludes start-ups.',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            unsecured: {
              label: '36-84 Months',
              summary: 'Only 36, 60 and 84 month loan periods are acceptable',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Allows Applicants with existing payday loans\n\nApplicant must have no more than two current (under $2000)\n\nWill be declined if more than 2 in the last 90 days (whether active or closed) - \nBeforePay, MyPayNow, etc. results in an automatic decline. \n\nWill not consider applicants with any new Personal Loans or cash advances taken in last 90 days',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly, Fortnightly & Monthly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Weekly, Fortnightly & Monthly \n\nWeekly - Divide monthly payment by 4\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'up to 5 missed repayments',
              summary:
                "The following facilities will not be considered:\n\nCurrently listed with a '2' or worse (30+ days past due)\n\n'3' or worse (60+ days past due) in past 12mths\n\n5 or more dishonours in the last 90 days bank statements \n\nNo missed payments",
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                '150% for assets under 13 years\n130% for assets 13years+\nMust be registered, road worthy and not reported stolen/written off\nVerimoto to be used, managed by MoneyPlace',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer\nSame day if loan agreement is accepted before 5pm\n\nBefore Loan Documents:\n90 days bank statements (via illion or bankstatements.com)\n\nCompleted customer ID Verification - done electronically\n\nRequired For Settlement:\nAll documents signed and returned electronically\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPayslips: x2 most recent and consecutive payslips\nBank Statements: Last 3 months bank statements for all accounts via illion - Nodifi will send the illion link to the client via SMS\nSelf Employed:  Rates Notice (MUST Be asset backed) Last 3 months business bank statements, and most recent Individual Tax return and Notice of Assessment\nRental Income: current signed rental lease agreement\nCentrelink: Most recent Centrelink Income Statement \n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nself declare in submission notes',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            unsecured: {
              label: 'No',
              summary: 'Only accept Permanent Residents or Citizens',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'broker@moneyplace.com.au',
          phone: '1300008003',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'borrow@moneyplace.com.au',
          phone: '1300008003',
          position: null,
        },
      ],
      Individual: {
        'South Australia': [
          {
            name: 'Gina Lo Grande',
            type: 'Individual',
            email: 'gina.logrande@moneyplace.com.au',
            phone: '0456 816 846',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Gina Lo Grande',
            type: 'Individual',
            email: 'gina.logrande@moneyplace.com.au',
            phone: '0456 816 846',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Adam Williams',
            type: 'Individual',
            email: 'adam.williams@moneyplace.com.au',
            phone: '0455 423 838',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Nathaniel Luu',
            type: 'Individual',
            email: 'nathaniel.luu@moneyplace.com.au',
            phone: '0428 286 044',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Nathaniel Luu',
            type: 'Individual',
            email: 'nathaniel.luu@moneyplace.com.au',
            phone: '0428 286 044',
            position: 'BDM',
          },
        ],
        National: [
          {
            name: 'Matt Hall',
            type: 'Individual',
            email: 'matt.hall@moneyplace.com.au',
            phone: '0459814465',
            position: 'Head of Sales and Partnerships',
          },
          {
            name: 'Molly Sanders',
            type: 'Individual',
            email: 'broker@moneyplace.com.au',
            phone: '1300008003',
            position: 'Broker Support Specialist',
          },
        ],
        Victoria: [
          {
            name: 'Marko Milutinovic',
            type: 'Individual',
            email: 'marko.milutinovic@moneyplace.com.au',
            phone: '0455237238',
            position: 'BDM',
          },
          {
            name: 'Mo Farahat',
            type: 'Individual',
            email: 'mo.farahat@moneyplace.com.au',
            phone: '0447882826',
            position: 'Broker Support Specialist',
          },
        ],
        Tasmania: [
          {
            name: 'Mo Farahat',
            type: 'Individual',
            email: 'mo.farahat@moneyplace.com.au',
            phone: '0447882826',
            position: 'Broker Support Specialist',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'MORRIS',
    logo: 'lender-logo-morris',
    categories: ['subprime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '118293639319',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'No Doc\nMinimum 12 months ABN \n\nPrimary Policy (Low Doc)\nNo minimum age restrictions\n\nPrimary Plus (Low Doc)\nNo minimum age restrictions\n\nPremium (Full Doc)\n12mths ABN preferred \nGST registration required',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'No Age Limit',
              summary: 'No age restrictions on assets',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Morris will fund most assets, as long as it\nHas a serial number\nIs movable\nHas a commercial use to the business purchasing.\n\nAnything outside the ordinary, please check with BMD before lodgement.',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Streamline - Up to 40%\n\nPrimary - Up to 40%\n\nPrimary Plus - Up to 30%\n\nPremium - Up to 30%',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Discharged Bankruptcy',
              summary:
                'Unable to assist with current bankruptcies, but will consider from day 1 discharged, depending on strength of application.',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Morris will fund Beauty Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Morris Finance Ltd',
              summary: 'Interested Party to be listed as:\n\n"Morris Finance Ltd"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund classic vehicles. Confirm application with BDM prior to submission',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary: 'No maximum enquiry numbers',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'No credit scoring minimum.',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Equifax Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'No Unpaid Financial',
              summary:
                'Paid Financial Defaults - YES\n\nUnpaid/Paid Non-Financial Defaults - YES\n\nUnpaid Financial Defaults - NO\n\nReasonable explanation required on ALL applications with any kind of default or missed payment',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary: 'No minimum deposit required for applications',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nApplication Form \nAsset & Liability Statement\nManagement figures or latest financials \n3-6 months bank statements',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'See More',
              summary:
                'No Doc\nNo financial docuements are required\n\nPrimary Policy (low-doc)\n3 months business bank statements are required\n\nPrimary Plus (Low Doc)\n6 months business bank state,ents are required',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'Based on Payment History, will charge a percentage of the remaining interest',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Will fund Exotic Vehicles for PTY LTD entities, however, case by case for sole traders.\n\nIf unsure, confirm with BDM before submission.',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grey Imports Accepted',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary:
                'Contracts written in the name of a company will require the personal guarantees of all directors',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: $175,000',
              summary:
                'Minimum and Maximum lend amounts are based on the application type\n\nStreamlined:\n$5,000 - $40,000\n\nPrimary:\n$5,000 - $75,000\n\nPrimary Plus:\n$75,000 - $125,000\n\nPremium:\n$125,000 - $175,000',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 60 Months',
              summary: 'Minimum 12 Months \nMaximum 60 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low-Doc, No-Doc',
              summary:
                'Morris offer both a No Doc policy, and a Low-Doc policy, both have different maximum loan amounts. \n\nUnder the no Doc policy, No financial documents or figures are required for approval.\n\nUnder the Low Doc policy, 3 or 6 months business bank statements are required, depending on the loan amount.\n\nPlease consult the Morris  Guide PDF in the Morris Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary:
                "Morris prefer the asset be in line with retail value - However, If value books outside of Redbook retail, the lender may accept current examples from car sales (e.g similar KM's, same age etc)\n\nWill complete desktop valuations on other equipment.\n\nContact BDM to discuss applicants circumstances",
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Yes, Morris will consider chattel mortgages for PAYG clients',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Morris will fund Prime Movers.',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration (if applicable)\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if vehicle under finance)\n\n\nInspection\nVeriMoto\nOlasio\nRedbook',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will consider refinancing, Morris require an up-to-date statement for the current account to show good repayment history',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Not accepted',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'No',
              summary: 'No restricted sectors or assets, as long as it makes sense.',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Morris will fund sale and Buybacks:\n\nNo age restrictions on assets\nNo time restrictions since date of purchase\nProof of ownership/registration papers up front\nPhotos of front, back and both sides\nPhoto of Compliance plate\nPhoto of ODO reading \n\nNo Verimoto required',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'No',
              summary: "Morris won't consider someone as asset backed if the property is in their spouses name.",
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Day 1 ABN required \n\nSee Start up guide for more information',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Morris will look at vehicles used for Taxi and Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: "No Temporary Visas\n\nAustralian Citizens or PR's only",
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: "Warranties can't be included.",
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit',
          type: 'Broker Support',
          email: 'applications@morrisfinance.com.au',
          phone: '0352233453',
          position: null,
        },
        {
          name: 'Settlements',
          type: 'Broker Support',
          email: 'settlements@morrisfinance.com.au',
          phone: '0352233453',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '0352233453',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Jackson Davis',
            type: 'Individual',
            email: 'jackson@morrisfinance.com.au',
            phone: '0400 146 203',
            position: 'State Manager - Broker Network',
          },
        ],
        'Western Australia': [
          {
            name: 'Jackson Davis',
            type: 'Individual',
            email: 'jackson@morrisfinance.com.au',
            phone: '0400 146 203',
            position: 'State Manager - Broker Network',
          },
        ],
        'South Australia': [
          {
            name: 'Jackson Davis',
            type: 'Individual',
            email: 'jackson@morrisfinance.com.au',
            phone: '0400 146 203',
            position: 'State Manager - Broker Network',
          },
        ],
        Tasmania: [
          {
            name: 'Jackson Davis',
            type: 'Individual',
            email: 'jackson@morrisfinance.com.au',
            phone: '0400 146 203',
            position: 'State Manager - Broker Network',
          },
        ],
        'New South Wales': [
          {
            name: 'Daniel Fraser',
            type: 'Individual',
            email: 'd.fraser@morrisfinance.com.au',
            phone: '0448 180 632',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Simon Lumley',
            type: 'Individual',
            email: 's.lumley@morrisfinance.com.au',
            phone: '0455555497',
            position: 'BDM',
          },
        ],
        National: [
          {
            name: 'Jessica Taylor',
            type: 'Individual',
            email: 'j.taylor@morrisfinance.com.au',
            phone: '0411534543',
            position: 'National Settlments Manager',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'MOULA',
    logo: 'lender-logo-moula',
    categories: [],
    'applicant-types': ['Commercial'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '117264476742',
    facets: {
      commercial: {
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: 'Up to 4%',
              summary:
                'The origination fee agreed with the customer is equal to the value of the commission (inc GST) paid. For example, if the broker commission selected is 3%, the origination fee is 3%.',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Preferred scores above 600 - Equifax Negative score\n\nScores below 600 considered on case by case basis, and will incur a higher rate\n\nMinimum score of 400 - Equifax Negative Score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary:
                'Minimum credit score of 400. If there is a default - must be paid with a reasonable explanation',
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Property Developers/Builders \nGambling/Gaming\nAdult Industries\nDebt Collection\nTattoo Studios\nCertain Agriculture\nCertain Registered Training Organisations\n Lenders/Pawnbrokers',
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '• Loan Amount <$150,000: 6 months Bank Statements\n\n• Loan Amount >$150k: Full Financials',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000.00 - $250,000.00',
              summary: '$5,000.00 - $250,000.00',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Up to 4%',
              summary:
                'The origination fee agreed with the customer is equal to the value of the commission (inc GST) paid. For example, if the broker commission selected is 3%, the origination fee is 3%.',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose Acceptable',
              summary: 'Any Business Purpose Acceptable',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '12-24mths',
              summary: '12-24mths',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Business Loan Only',
              summary: 'Business Loan Only',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: '$60,000',
              summary: '$60,000',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'Fortnightly',
              summary: 'Fortnightly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'No early payout fee',
              summary: 'No early payout fee',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '15.99% - 35.99%',
              summary: '15.99% - 35.99%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Percentage Rate',
              summary: 'Annual Percentage Rate',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Not required',
              summary: 'Property Security not required',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Not set in stone, as it can differ by industry and level of debt the business holds.\n\nAs a Guide:\n• 100% of average Monthly turnover\n• 150% for trades, retail, and hospitality\n• 300% for professional services',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'Minimum 6 months',
              summary: 'Minimum 6 months',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'partners@moula.com.au',
          phone: '1300885236',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'support@moula.com.au',
          phone: '1300880972',
          position: null,
        },
      ],
      Individual: {
        National: [
          {
            name: 'Sam Sfeir',
            type: 'Individual',
            email: 'sam.sfeir@moula.com.au',
            phone: '0448253430',
            position: 'Head of Sales',
          },
        ],
        'New South Wales': [
          {
            name: 'Peter Cutuli',
            type: 'Individual',
            email: 'peter.catuli@moula.com.au',
            phone: '0419675792',
            position: 'BDM',
          },
          {
            name: 'Steven Graison',
            type: 'Individual',
            email: 'steven.graison@moula.com.au',
            phone: '0429185386',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Peter Cutuli',
            type: 'Individual',
            email: 'peter.catuli@moula.com.au',
            phone: '0419675792',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Sam Brant',
            type: 'Individual',
            email: 'sam.brant@moula.com.au',
            phone: '0498073583',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Linette Laverdure',
            type: 'Individual',
            email: 'linette.laverdure@moula.com.au',
            phone: '0447789482',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Linette Laverdure',
            type: 'Individual',
            email: 'linette.laverdure@moula.com.au',
            phone: '0447789482',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Linette Laverdure',
            type: 'Individual',
            email: 'linette.laverdure@moula.com.au',
            phone: '0447789482',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Gillian Paton',
            type: 'Individual',
            email: 'gillian.paton@moula.com.au',
            phone: '0457090612',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Now Finance',
    logo: 'lender-logo-nowfinance',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '73277899668',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
            unsecured: {
              label: 'Expand to See More',
              summary: 'Minimum 18yo, however, if client is under 21, please call BDM first',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Passenger/Light Commercial/Caravans/Campervans/Motorhomes/Boats\nStart of Term - No Maxmium\nEnd of Term - Max 20 years \n\nMotorcycle/Scooter \nStart of Term - Max 15 years\nEnd of Term - Max 20 years \n\nHorse Float \nStart of Term - Max 5 years\nEnd of Term - Max 12 years\n\nPWC/Jet Ski\nStart of Term - Max 15 years\nEnd of Term - Max 20 years\n\nRecreational\nStart of Term - Max 3 years\nEnd of Term - Max 7 years\n\nTrailer\nStart of Term - Max 5 years\nEnd of Term - Max 12 years',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'No Minimum, howver, where credit file is <24 months old, applicant will have the below restrictions in place:\n\n• $40k Max lend\n• 120% max LVR\n• 80% Debt to Income Ratio\n\nIf credit file is under <12 months -  refer to lender BDM. If customer has short term employment, restrictions will apply',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary:
                'Motor Vehicles\nLight Commercial\nCaravans\nCampervans\nMotorhomes\nBoats\nMotorcycle/Scooter\nHorse Floats\nPWC/Jet Ski \nRecreational\nTrailer',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Applicants on a visa \n\n30% plus 60+ Gambling transactions. Rate loading will apply if customer has anything for 31%-40% gambling Anything above 40% is a knockout',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons are available on a 24-60mth term\n\n\n\n24 Month term - 50% Max Balloon\n36 Month term - 40% max balloon\n48 Month term - 35% max balloon\n60 Month term - 30% max balloon\n\n\n• Only available on new passenger vehicles or light commercial vehicles\n• Max LVR is 110%',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: 'Max 2',
              summary:
                '90 days illion bank statements from the income account showing credits and living expenses are required\n\nNo more than 2 financial dishonours, but if any other dishonours are listed - workshop statements with the BDM\n\nAutomatic Declines:\n30% plus 60+ Gambling transactions. Rate loading will apply if customer has anything for 31%-40% gambling Anything above 40% is a knockout\r\n\nUp to 10 salary advance provider transactions will result in rate loading\n\nUp to 14 dishonors on 90 days bank statements will have an additional rate loan, More than 14 dishonors will result in decline\n\nAny combination of these adverses will result in a decline',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Bank Statements only required for Tier 3 and Tier 4 applicants \n\nIf required, must provide 90 days bank statements. Illion or bankstatements.com is preferred, but they will accept PDF versions',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant cannot have any bankruptcies or Part 9 on their file',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Applicant must have another source of income\n\nWill take up to 100% of the PAYG/Sole Trading income \n\nWill consider:\nGeneral pension\nCarer's Pension\nDisability Support Pension\nAged Pension\nFamily Tax a&b\nRent assistance\nChild Support Payments",
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested party to be listed as "Now Finance Auto"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must not have any court actions recorded on credit file',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Expand to see More',
              summary:
                'No specific limit or appetite, however, if there are a significant amount of enquiries, especially any pay day lenders etc, please contact your BDM',
            },
            unsecured: {
              label: '< 5',
              summary:
                "If there's a payday inquiry ($2,000 and below) and credit score is below 600 - Automatic decline \nIf large number of recent inquiries - Speak with BDM",
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Expand to see more',
              summary:
                'Minimum Comprehensive Score:\n500 (after submission)\n\nMinimum ONE Score:\n400 (after submission)',
            },
            unsecured: {
              label: 'Minimum 420 Comprehensive\nMinimum 360 OneScore',
              summary: 'Equifax One Score \n\nAFTER Now Finance inquiry - \nComprehensive score - 420\nONE Score - 360',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'No Guide',
              summary: 'No guide provided, contact BDM if there are concerns',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant cannot have any defaults, bankruptcy (inc discharged), court writs or judgments',
            },
            unsecured: {
              label: 'Paid Telco or Utility Only',
              summary: 'Applicants with paid telco or utility defaults are considered',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Not required',
              summary: 'Will accept a valid Australian Passport as primary ID',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No early payout fee applies',
            },
            unsecured: {
              label: 'Nil',
              summary: 'No early payout fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary:
                "No discount offered for EV's, but they will include a disbursement to the customer for the purpose of having an EV charger installed in their home. The maximum disbursement is 10% of the EV/PHEV value and is capped at $10k \n\nNo pre-approvals on EV's or PHEV's with a charger pack included, they need to know the full asset details at application stage. Please include full asset info in submission notes",
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Time/Part Time:\nFrom Day 1 if not on probation\nCustomers on Probation can apply, if the customer has industry continuity. The applicant must be classed as skilled or qualified\n\nCasual:\nMinimum 6 months in current role\n\nSelf-Employed:\n24mths ABN Active\n Need 1 NOA and 90-day bank statements or 1 NOA and latest BAS',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Minimum employment length requirements:\n\nFull time - Day 1 OK. No Minimum as long as no probation period\nPart time - Day 1 OK. No Minimum as long as no probation period\nCasual - >6months with current employer\nSelf Employed - Held ABN for 24 Months  (must have completed tax assessment)',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'WIll provide first time lending\n\nIf Applicants credit file is under 12 months old, maximum lend is $10,000 + Fees regardless of age of applicant',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will consider first time lends\n\nWhere credit file is <24months old, max lend is $40k, 120% max LVR, 80% Debt to Income Ratio',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Joint Applications are accepted',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: '$3,000 - $150,000',
              summary: '$3,000 - $150,000\n\nFirst time lends - Max $40k',
            },
            unsecured: {
              label: '$5,000 - $100,000',
              summary:
                'Unsecured Personal Loans - $5,000 - $50,000\nSecured Personal Loans - $15,000 - $100,000\n\nClients under the age of 25 are not eligible to borrow over $50k\nMax lend of $15k unsecured and $25k secured if credit file less than 12mths old',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Now Finance will fund for the following purposes:\n\nVehicle purchase\n Repairs/Upgrades \nTravel\nRenovations\nFurniture\nEducation\nDebt consolidation - up to 3 debts\nEquipment\nSurgery\nVehicle deposit\n\nWill finance up to 4 loan purposes within one loan',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24 - 84 months',
              summary: '24 - 84 months',
            },
            unsecured: {
              label: '18-84 Months',
              summary: 'Loan periods between 18 and 84 Months in 12 month increments are acceptable',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Dependant on Tier and asset type:\n\nPassenger/Light Commercial/Caravans/Campervans/Motorhomes/Boats\nPremium, Tier 1 & Tier 2 - Max 150% LVR\nTier 3 & 4 - Max 130% LVR\n\nElectric Vehicles\n110%\n\nMotorcycle/Scooter\nPremium & Tier 1 - Max 130% LVR\nTier 2 - Max 120% LVR \nTier 3 & 4 - Max 110% LVR\n\nHorse Floats\nPremium & Tier 1 - Max 120% LVR\nTier 2 - Max 110% LVR\nTier 3 & 4 - Max 105% LVR\n\nPWC/Jet-Ski's\nPremium & Tier 1 - Max 120% LVR \nTier 2 - Max 110% LVR\nTier 3 & 4 - Max 105% LVR\n\nRecreational\nPremiuim & Tier 1 - Max 120% LVR\nTier 2 - Max 110% LVR \nTier 3 % 4 - Max 105% LVR \n\nTrailers\nPremium & Tier 1 - Max 120% LVR\nTier 2 - Max 110% LVR \nTier 3 & 4 - Max 105% LVR",
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Must fit within LVR',
              summary: 'Must fit within LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "On a single applicant loan, if you acknowledge that the non-signing spouse is employed, we can split rent and mortgage and don't require evidence on file. General living expenses will also be reduced",
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: 'Not available for Auto Product',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Considered',
              summary:
                'Refer to BDM\n\nIf comprehensive credit score is under 600, applicant cannot have any active payday loans in the last 6mths',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                "Only allows applicants with historical payday loan\n\nNo payday lender enqs on file for an 6 month period if the customer's credit score if under 600. \nIf the score is over 600 after the NOW finance enquiry, this may be considered",
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Weekly & Fortnightly\n\nNow Finance provide a weekly and fortnightly breakdown on loan documents. \n\nThey do not offer monthly repayments."',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'W / F /M',
              summary: 'Weekly\nFortnightly\nMonthly',
            },
            unsecured: {
              label: 'W/F',
              summary: 'Weekly & Fortnightly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Weekly & Fortnightly\n\nNow Finance provide a weekly and fortnightly breakdown on loan documents. \n\nThey do not offer monthly repayments.',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Private sales purchases have the same LVR and max loan guidelines as a dealer purchase\n\nVerimoto verification required\n\nNo private sales on horse floats or trailers',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes - Mid-term available',
              summary: 'Will assist with mid term refinance with the minimum loan amount being $15k',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Now Finance Portal has an inbuilt remote postcode checker. The deal won't be offerered an interest rate if they are within these restricted postcodes",
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'Up to 5 missed payments',
              summary:
                '6/X in the last 24mths - Instant decline \nMuliple late payments in the last 90 days on the same credit facility - Instant decline \n 2,3,4,5 outside of the last 90 days - case by case, but can be reviewed',
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Assets can be used as security for the loan\n\nMotor Vehicles\nMotorbikes\nCaravans\nBoats (inc engine and trailer)\n\nRedbook good wholesale value for vehicles and motorbikes\nCaravans and boats manual valuation by NOW finance\nSecured up to $50k - Minimum security coverage of 33%\nSecured up to $100k - Minimum security coverage of 60%',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfered twice per day at 10am and 4pm (EST)\n\nBefore Loan Documents:\n90 days bank statements (via illion or PDF)\n\nCustomer ID Verification - sent to client via SMS \n\nProof of clients banking \n\nRequired For Settlement:\nAll documents signed and returned electronically\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer\nOvernight Transfer\n\nBefore Loan Documents:\n90 days bank statements (via illion) \n\nCustomer ID Verification - sent to client via SMS \n\nProof of clients banking \n\nRequired For Settlement:\nAll documents signed and returned electronically\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Overtime - 100%\nCommissions/Bonuses (must be paid monthly) - 80%\nRental Income - 90%\nCentrelink and/or Child Support - \n(Up to 50% of total application income) will consider general pension, carer's pension, DSP, Aged pension, Family Tax A&B, rent assistance and child support payments\nApplications submitted in July and August will require last June payslip showing YTD earnings for FY23 - the payslip period end date must be before June 30\nFrom September 1, we only require 1 payslip dated within last 30 days",
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: null,
              summary: null,
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent \nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nAustralian Drivers License or Australian Passport\n\nProof of Income\nPremium, Tier 1, Tier  2 - 1 payslip no older than 30 days old\nTier 3 and 4 - 90 days bank statements',
            },
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPayslips: x2 most recent and consecutive payslips\nBank Statements: 90 days statements for all accounts via illion - Nodifi will send a link to the client via SMS\nSelf Employed: Notice of Assessment and latest BAS required\nRental Income: current signed rental lease agreement\nCentrelink: Most recent Centrelink Income Statement \n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nx2 most recent and consecutive payslips',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '5 Tiers',
              summary:
                'Premium:\nCredit Score 1080+\nHome-Owner, Mortgaged or renting\nBuying a new or demo asset\n\nTier 1\nCredit score 800+\nHome-Owner, Mortgage, renting \n\nTier 2\nCredit Score 800+\nBoarding/other\nOR\nCredit Score of 660-799\nHomeowner, mortgaged, renting\n\nTier 3\nCredit Score of 660-799\nBoarding/other\nOR\nCredit Score of 500-659\nAny Residential Status\n\nTier 4\nNo credit file found',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'no Tier upgrades',
              summary: 'No tier upgrades, as tier and rate is dependant on credit score and residential status',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'Applicants must be Australian Citizen or Permanent Resident',
            },
            unsecured: {
              label: 'No',
              summary:
                'Applicants on a Visa are not considered\nMust be Australian Citizen or Permanent Resident (No 457 visa applicants)',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit/Settlements',
          type: 'Broker Support',
          email: 'inquiries@nowfinance.com.au',
          phone: '1300367716',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '1300275669',
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'Ben Murphy',
            type: 'Individual',
            email: 'bmurphy@nowfinance.com.au',
            phone: '0439 204 006',
            position: 'State Sales Manager',
          },
          {
            name: 'Rowan Burke',
            type: 'Individual',
            email: 'rburke@nowfinance.com.au',
            phone: '0488 113 505',
            position: 'BDM',
          },
          {
            name: 'Naythen Carl',
            type: 'Individual',
            email: 'ncarl@nowfinance.com.au',
            phone: '0456002331',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Ben Murphy',
            type: 'Individual',
            email: 'bmurphy@nowfinance.com.au',
            phone: '0439 204 006',
            position: 'State Sales Manager',
          },
        ],
        National: [
          {
            name: 'Heath Mackay',
            type: 'Individual',
            email: 'hmackay@nowfinance.com.au',
            phone: '0411069231',
            position: 'National Manager - Broker',
          },
          {
            name: 'Darren Atkinson',
            type: 'Individual',
            email: 'datkinson@nowfinance.com.au',
            phone: '0499200027',
            position: 'General Manager - Auto',
          },
        ],
        'New South Wales': [
          {
            name: 'Costa Vrontas',
            type: 'Individual',
            email: 'cvrontas@nowfinance.com.au',
            phone: '0487317550',
            position: 'BDM',
          },
          {
            name: 'Steve Rabbitt',
            type: 'Individual',
            email: 'srabbitt@nowfinance.com.au',
            phone: '0427844899',
            position: 'BDM',
          },
          {
            name: 'Dela Ahiabor',
            type: 'Individual',
            email: 'dahiabor@nowfinance.com.au',
            phone: '0459951403',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Delray Williams',
            type: 'Individual',
            email: 'dwilliams@nowfinance.com.au',
            phone: '0458 989 073',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Delray Williams',
            type: 'Individual',
            email: 'dwilliams@nowfinance.com.au',
            phone: '0458 989 073',
            position: 'BDM',
          },
          {
            name: 'John Anestopoulos',
            type: 'Individual',
            email: 'janestopoulos@nowfinance.com.au',
            phone: '0438 609 847',
            position: 'BDM',
          },
          {
            name: 'Renee Tokona',
            type: 'Individual',
            email: 'rtokona@nowfinance.com.au',
            phone: '0473869146',
            position: 'BDM',
          },
          {
            name: 'Marc Robison',
            type: 'Individual',
            email: 'mrobison@nowfinance.com.au',
            phone: '0447237136',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Delray Williams',
            type: 'Individual',
            email: 'dwilliams@nowfinance.com.au',
            phone: '0458 989 073',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'David Hill',
            type: 'Individual',
            email: 'dhill@nowfinance.com.au',
            phone: '0456720333',
            position: 'BDM',
          },
          {
            name: 'Kylie Richardson',
            type: 'Individual',
            email: 'krichardson@nowfinance.com.au',
            phone: '0457905808',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'ONDECK',
    logo: 'lender-logo-ondeck',
    categories: [],
    'applicant-types': ['Commercial'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '156249741280',
    facets: {
      commercial: {
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '4%+GST',
              summary: '4%+GST',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: '400 Company Score',
              summary: '400 Company Score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Case by Case',
              summary: 'small paid defaults my be considered - liaise with BDM prior to submission',
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                '• Residential Construction\n• Fruit and vegetable retailers\n• Transport and logistics must be trading 5yrs min',
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Loans below $175,000: \n• 6 months bank statements (illion or PDF) \n\nLoans > $175,000:\n• 6 month Bank Statements \n• Previous years financials',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$10,000 to $250,000',
              summary: '$10,000 to $250,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: '3%',
              summary: '3% of loan principal',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose',
              summary:
                'Any legitimate purpose\n\nTax must be up to date, payments sighted on bank statements and no more that 10% annual revenue. No competitor Dishonours or adversities on the credit file',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '6-24 months',
              summary: '6-24 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Business Loan Only',
              summary: 'Business Loan',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: '$100,000 per annum',
              summary: '$100,000 per annum',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Loans < $150,000: Daily or Weekly\n\nTerm > $150,000: Weekly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expoand to See More',
              summary: 'Early payout fee is 75% of any unearned interest at the time the client leaves the loan.',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '19% - 27%',
              summary: '19% to 27%, dependant on risk assessment after submission',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Simple Interest',
              summary: 'Annual Simple Interest',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Directors Guarantee',
              summary: 'Directors Guarantee',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Every client will be calculated differently for capacity calculations, depending on industry, time in business and banking conduct',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'Minimum 1 year',
              summary: 'Minimum 1 year',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'broker@ondeck.com.au',
          phone: '1800831294',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'customerservice-au@ondeck.com.au',
          phone: '1800 676 652',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Miriam Portela',
            type: 'Individual',
            email: 'mportela@ondeck.com.au',
            phone: '0425 046 847',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Miriam Portela',
            type: 'Individual',
            email: 'mportela@ondeck.com.au',
            phone: '0425 046 847',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Miriam Portela',
            type: 'Individual',
            email: 'mportela@ondeck.com.au',
            phone: '0425 046 847',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Miriam Portela',
            type: 'Individual',
            email: 'mportela@ondeck.com.au',
            phone: '0425 046 847',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Vlasi Chletsos',
            type: 'Individual',
            email: 'vchletsos@ondeck.com.au',
            phone: '0485867114',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Vlasi Chletsos',
            type: 'Individual',
            email: 'vchletsos@ondeck.com.au',
            phone: '0485867114',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Vlasi Chletsos',
            type: 'Individual',
            email: 'vchletsos@ondeck.com.au',
            phone: '0485867114',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Vlasi Chletsos',
            type: 'Individual',
            email: 'vchletsos@ondeck.com.au',
            phone: '0485867114',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Pepper',
    logo: 'lender-logo-pepper',
    categories: ['prime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '120262031137',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                "Most applicants will require Minimum 2 years ABN registration.  \n\nMinimum ABN registration requirements effects applicants rate tiering.\n\nTier A:\n5 years ABN Registration \n3  years GST Registration \n\nTier B:\nMinimum 2 years ABN Registration\nMinimum 1 year GST Registration\n\nTier C (GST):\nMinimum 2 years ABN Registration and;\nMinimum 1 year GST Registration OR\nMinimum 1 day GST Registration (2mths Bank statements) \n\n\nTier C (NO GST):\nMinimum 2 years ABN Registration \n(2mths bank statements required showing regular credits, which are not PAYG)\n\n1 Day ABN's may be considered for Carpenters, Plumbers, Electricians, and Mechanical Trades - consult the Pepper Matrix PDF in the Pepper Lender Resources folder, or contact your BDM before submission.",
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Tertiary Assets:\nMaximum 8 years old at End of Term\n\nAll other assets:\nMaximum 15 years old at End of Term\n\nMotor Vehicles\nTier A: 20 Years End of Term\nTier B & C: 15 yeats End of Term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Primary (Max 60mths with balloon or up to 84mths - No Balloon) \n\nMotor Vehicles\n Motorbikes\nATV's\nBuses\nTrailers\nCaravans\nMaterial Handling Equipment\nWheeled Construction Equipment\nRigid Trucks\nMotorhome\nEarthmoving Equipment\nAgricultural Equipment\n Green Goods\nLight Commerical Vehicles (up to 4.5t)\n\nSecondary  (Max 60mths with Balloon)\n\nGenerators & Compressors\nConcrete Cutters\nIndustrial Printers\nEngineering Equipment\nMechancial Equipment \n Road Making Equipment\nWood Working Equipment \nConstruction Equipment (Non-wheeled & Non-tracked)\n\nTertiary (Max 60mths - No Balloon) \n\nGym Equipment\nSolar Equipment\nOffice Equipment\nPortaloo\nPoint of Sale Equipment\nVending/gaming Machines\nShipping Containers\nSkip Bins\nMoveable Silo\nMedical, Dental & Laser Equipment\nSpecialised Food trucks\nLED lighting/VMS Board\nComputer/Telephone Hardware \nGPS & Surveying Equipment\nNon-fixed water & Diesel Tanks\nFood Manufacturing/kitchen fit-out Equipment \n\nAll Equipment must be moveable with a serial number and not fixed to another asset",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for most asset types \n\nBalloons are calculated based on the Value of the Asset Minus ON-ROADS\n\nOnly available to Tier A & Tier B qualified customers\nStandard Balloons however 30% on 5 year loan term\n\nMotor Vehicles\nLight/Small/Medium - New/Demo - 1yo\n12 -24mth term = 50%\n36mth term = 45% \n48mth term = 40%\n60mth term = 35% \n\nLight/Small/Medium - 2-3 years old \n12-24mth term = 40%\n36-48mth term = 35%\n60mth term = 30%\n\nLight/Small/Medium - 4 - 5 years old\n12-24mth term = 30%\n36mth term = 25%\n48-60mth term = 20%\n\nTransport\nHeavy Commercial & Green Goods (TYPE A)\n24mth term - 50%\n36mth term = 40%\n48mth + 60 mnth term = 30%\n\nYellow Goods (TYPE A)\nFORKLIFT \n24mth term = 50%\n36mth term = 40%\n48mth & 60mth term  = 30%\n\nEXCAVATOR, EARTHMOVING & CONSTRUCTION MACHINES\n24 mnth term - 45%\n36 mnth term - 35%\n48 -60 mnth term - 25%\n\nSeondary Goods\nGENERATORS & COMPRESSORS \n24mth term = 40%\n36mth term = 30%\n48mth term = 20%\n60mth term = 10%\n\nCONSTRUCTION EQUPIMENT (non-wheeled) \n24mnth term - 35%\n36mnth term - 25%\n48mnth term - 15%\n60mnth term - 10%\n\nPLANT & EQUIPMENT\n24mnth term - 20%\n36mnth term - 10%\n48mnth term - 5%\n60mnth term - N/A',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'If Qualified',
              summary:
                'Medical equipment such as laser machines accepted, as long as they are a GP or Medically  qualified to use the device as it may come under medical and dental. \n\nAny other beauty equipment can be checked with BDM',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Pepper Asset Finance',
              summary: 'Interested Party to be listed as:\n\n"Pepper Asset Finance"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund classic vehicles',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No specific policy on amount of enquireis, however, applicant CANNOT have a payday enquiry from within the last 6 months.',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary:
                'No Score requirements for Commercial loans. Applicants with low credit scores will be assessed on a case by case basis.',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: '< $1,000 paid telco accepted',
              summary:
                '< $1,000 Paid defaults for telco/utilities accepted on rare occasions, depending on applicants overall profile',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'On request',
              summary: 'Will be case by case basis, generally not needed if strong overall profile',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Last 2 years financials and commitment schedule (company or Trust applications)\nLast 2 years Tax returns and NOA's (sole trader and partnership applications)\nTrust Deed (if applicable)\n2 Month Bank statements (For Tier C applicants who are GST registered less han a year)\n\nApplicant may qualify under Pepper No-Doc policy - Please check the Pepper Matrix PDF located in the Pepper lender resources folder for more information.",
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No Doc application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Pepper apply a discount of 0.7 to any remaining interest outstanding.\n\nWhen a Pepper commercial contract is paid out early,  essentially the payout is equal to the principal balance outstanding  (including any arrears, interest, and other amounts outstanding), plus 30% of the future interest outstanding.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: 'Grey Imports are not acceptable assets',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See More',
              summary:
                "We only require 1 director to guarantee, but require 2 directors to sign the loan agreement on behalf of the business  \nAll directors will be required to provide certified ID and complete a privacy form if they're more than 25% sharehoklders",
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $5,000\nMax: $300,000',
              summary:
                "Minimum and Maximum lend amounts are based on the Sale type and applicants overall profile\n\nTier A Applicants:\nPrimary Assets - $5,000 - $300,000\nSecondary Assets - $5,000 - $150,000\nTertiary Assets - $5,000 - $75,000\n\nTier B Applicants:\nPrimary Assets - $5,000 - $150,000\nSecondary Assets - $5,000 - $150,000\nTeritary Assets - $5,000 - $55,000\n\nTier C applicants:\n$5,000 - $40,000\n\n(Tier A & B Only) Caravans Limited UP TO:\n$110,000\n\nMotorbikes Limited UP TO:\nTier A & B - $55,000 (dealer sales)\nTier C - $40,000 \n\nATV's/Off Road Bikes UP TO:\nTier A & B - $50,000 (dealer sales)\nTier C - $40,000",
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary: 'Minimum 12 Months \r\nMaximum 84 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No Doc',
              summary:
                'Pepper offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Pepper Matrix PDF in the Pepper Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '180%',
              summary:
                'Motor Vehicles\nMaximum LVR of 180% retail value, for tier A and B applicants for the asset\n140% for Tier C\n\nOther Assets\n125% accross all Tiers',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles, Marine, Motorbikes, Caravans, Camper Trailers - only one per loan (with the exception of a marine package which has a boat, motor, and trailer).\n\nAll other Commercial Assets - multiple per loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'PAYG Chattel Mortgage not accepted',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: "Pepper won't fund Prime Movers",
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Private sales not allowable on Tertiary Assets\n\nAsset must be VERIMOTO, REDBOOK or OLASIO verified\r\n\r\n\r\nVerimoto/Olasio\r\nPrivate seller is provided with a link from Verimoto/Olasio and needs to provide:\r\n\r\n• Clear copy of vendor Drivers License (front and back)\r\n• Selfie photo holding ID to confirm identity\r\n• Photo of each side of asset (including front and back)\r\n• Photo of odometer\r\n• Photo of VIN plate \r\n• Photo of registration plate \r\n• Photo of interior (front and back)\r\n• Current Registration Certificate\r\n• Clear PPSR (Verimoto will complete this)\r\n• Current Payout Letter (if applicable)\r\n• Vendor PRIVACY required if using OLASIO\r\n\r\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted. \r\n\r\nMust also provide:\r\nPrivate sale tax invoice\r\n\r\nRedbook\r\nRedbook will call the seller to organise an inspection time. They will then provide a report with all required photos. The seller will also need to provide the following:\r\n• Clear copy of vendor Drivers License (front and back)\r\n• Current Registration Certificate\r\n• Current Payout Letter (if applicable)\r\n• Vendor PRIVACY required\r\n\r\nMust also provide:\r\nPrivate sale tax invoice',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'No',
              summary:
                'No Mid Term refinance for Commercial, unless there is a change of structure – sole trader to company need to move asset under the business.',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary: 'People moving (eg. taxi, uber)\nAsset Hire\nLong Haul transport (prime movers)\nLimousines',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'No',
              summary: 'Pepper does not allow the assets to be brought back',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will qualify as a tier B if property in spouses name',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Must be trade continuity eg plumber, electrician \n\nMinimum 1 day ABN/GST accepted:\nTool of Trade vehicle only\nCarpenters, Plumbers & Electricians, Mechanical trades accepted < 24mths if PAYG industry continuity is evident/completed their trade apprenticeship.\n\nAll other requirements of Tier C to be met - please call BDM to discuss before submission.',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund taxis or vehicles used for Rideshare",
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary:
                'No Temporary Visas under low doc \n\nSkilled Visas may be considered under full doc depending on profile and strength of applicant, contact BDM to discuss prior to submission.',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Some financed warranties accepted, contact BDM to discuss option',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: 'Minimum 18+',
              summary: 'Applicant must be atleast 18 years old',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles\n20 years End of Term\n\nAll other assets\n15 years End of Term for all other assets',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Pepper can assist with first time lends. No minimum credit file required',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Motor Vehicles\nMotorbikes\nBoats\nJetskis\nCaravans\nCampervans\nMotorhomes',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons are available on a 12-60 month loan terms. \n\n\nPassenger Vehicles - NEW, Demo & 1Yr\n12 & 24 month term: 50% balloon\n36 Month term - 45% max balloon\n48 & 60 Month term - 40% max balloon \n        \nPassenger Vehicles - 2-3 years old\n12,24 & 36 month term: 40% balloon\n48 Month term - 35% max balloon\n60 Month term - 30% max balloon \n\nPassenger Vehicles - 4-5 years old\n12 & 24 month term: 30% balloon\n36 Month term - 25% max balloon\n48 & 60 Month term - 20% max balloon \n\nLight Commercial Vehicles: NEW, Demo & 1Yr\n12 & 24 month term: 50% balloon\n36 Month term - 45% max balloon\n48 month term: 40% max balloon\n60 Month term - 35% max balloon \n        \nLight Commercial Vehicles: 2-3 years old\n12 month term: 45% balloon\n24 month term: 40% balloon\n36 month term: 35% balloon\n48 Month term - 30% max balloon\n60 Month term - 25% max balloon \n\nLight Commercial Vehicles: 4-5 years old\n12 month term: 35% balloon\n24 month term: 30% balloon\n36 month term: 25% balloon\n48 & 60 Month term - 10% max balloon\n \nMotorcycle (ON ROAD): NEW\n12 & 24 Month term - 50% max balloon\n36 & 48 Month term - 45% max balloon \n      60 Month term - 40% max balloon       \n      \n     Motorcycle (ON ROAD): 1-3 years old\n12 & 24 Month term - 30% max balloon\n36 & 48 Month term - 25% max balloon\n      60 Month term - 20% max balloon     \n\nMotorcycle & ATV (OFF ROAD): NEW ONLY\n12 & 24 Month term - 20% max balloon\n36 & 48 Month term - 15% max balloon \n      60 Month term - 10% max balloon  \n   \n Marine and Caravans: NEW\n12 & 24 Month term - 35% max balloon\n36 & 48 Month term - 30% max balloon \n      60 Month term - 20% max balloon \n                            \n Marine and Caravans: NEW\n12 & 24 Month term - 20% max balloon\n36 & 48 Month term - 15% max balloon \n      60 Month term - 10% max balloon',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Bank Statements generally not required\nMay be requested to confirm payment history or salary credits, or if client receives Centrelink or has payday enquiries evident\n\nIf requested, applicant must have clean banking conduct',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary:
                'You must to disclose to Pepper that applicant was previously bankrupt.\nPart IX must be off file',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Centrelink only applicants considered if they service for the lend\n\nWill generally be Tier C, unless they have confirmable credit or are asset-backed',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Pepper Asset Finance"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Case by Case Scenario - best to workshop with BDM\n\nUsually allowed if under $1000 and listed as paid\nApplicant will need to show redeemable credit after the default to overturn',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary: 'No payday enquiries in the last 6 months\n\nAll payday enquiries on file will be questioned',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: 'No Minimum',
              summary: 'No minimum credit score \n\nWill use Comprehensive Scoring',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary:
                'Paid NON Financial ONLY\n\nUtility default must be under $1,000 - only considered for strong applicants, contributing a deposit',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Drivers licence required\n\r\n*The client must have the physical ID on them\r\n*Won’t accept an expired drivers Licence\r\n*Won’t accept interim or digital copy\r\n*Only accept – Drivers Licence and Passport\r\n*ID must be clear and readable\r\n*If using passport – Proof of address must also be provided – Bank Statement or utility bill (valid within the last 3 months)',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Pepper charge $600 for early termination, which reduces evenly per month to nil at the end of the loan term.\n\nPlus\n\n$150 admin fee',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: 'Pepper does not offer green car discounts',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time: \nMinimum 3 months \nWill look at continual employment if applicant is in the same industry\n\nPart time: \nMinimum 6 months\n\nCasual: \nMinimum 12 months \nScaled by 90%\n\n Seasonal Employment: \nMinimum 2 Years\nApplicant will require tax returns',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will assist with first time lends\nWill almost always be a Tier C capped at $50k (inc fees)\n\nIf client has substantial genuine savings ($50k+) the client may be upgraded to Tier B/A',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: '$5,000 - $150,000',
              summary:
                '$5,000 - $150,000\n\nMaximum lend $75,000 for Private Sales\n\nMaximum lend $50,000 for Tier C applicants',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '12 - 84mths',
              summary: 'Minimum 12 Months \nMaximum 84 Months\n\nTerms available in 1 month intervals',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '150%',
              summary:
                'Maximum LTV is based on applicants risk tier.\n\nMotor Vehicles and Motorbikes (on road)\nTier A, B:\nUp to 180%\n\nTier C\n140%\n\n\n\nCaravans\nTier A, B:\r\nUp to 140%\r\n\r\nTier C\r\nN/A\n\n\nMarine\nTier A, B:\r\nUp to 130%\r\n\r\nTier C\r\nN/A\n\n\nMotorbikes (off ROAD)\nTier A, B:\r\nUp to 180%\r\n\r\nTier C\r\nN/A',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Needs to fit within LVR Requirements and \nNo Residuals on Negative Equity \n60 month term preferred',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Non-borrowing spouse income can be used to offset household expenses\n\nPepper requires the non-borrowing spouse to sign a "Privacy consent other party consumer loan e.g spouse/partner" to offset the income\n\nNeed to provide spouses\' name, phone number, email address and monthly income  in lender portal \n\nx2 most recent and consecutive payslips or employment contract if new in job\r\nSelf-Employed Non-Borrowing Spouse requires minimum 12mths employment with latest completed Individual Tax Return (all pages) and Notice of Assessment',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary:
                'Any pay advance is an automatic knockout\n\nWill treat them the same as payday loans so any enquiry within 6 months of $5,000 or less will be an instant knock out.  Regardless of whether they took it out or not.\n\nIf seen on bank statements applicant will need to wait 6 months until the last reported repayment on the statements.',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No',
              summary:
                'Tier A – Payday lenders enquires / loans are now accepted as long as there\nis no evidence of any adverse payments\n\nTier B - Payday lender *ENQUIRY* will be accepted if bank statements are\nprovided and confirmation the loan did not proceed\n\nTier C – No payday lender enquires or loans accepted  for the last 6months',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Fortnightly - Divide monthly payment by 2',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'F / M',
              summary: 'Fortnightly\nMonthly',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Asset must be VERIMOTO, REDBOOK or OLASIO verified\n\n\nVerimoto/Olasio\nPrivate seller is provided with a link from Verimoto/Olasio and needs to provide:\n\n• Clear copy of vendor Drivers License (front and back)\n• Selfie photo holding ID to confirm identity\n• Photo of each side of asset (including front and back)\n• Photo of odometer\n• Photo of VIN plate \n• Photo of registration plate \n• Photo of interior (front and back)\n• Current Registration Certificate\n• Clear PPSR (Verimoto will complete this)\n• Current Payout Letter (if applicable)\n• Vendor PRIVACY required if using OLASIO\n\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted. \n\nMust also provide:\nPrivate sale tax invoice\n\nRedbook\nRedbook will call the seller to organise an inspection time. They will then provide a report with all required photos. The seller will also need to provide the following:\n• Clear copy of vendor Drivers License (front and back)\n• Current Registration Certificate\n• Current Payout Letter (if applicable)\n• Vendor PRIVACY required\n\nMust also provide:\nPrivate sale tax invoice',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Minimum 12 months of current conduct to be sighted before refinance will be considered\n\nLoan Term MUST equal same end date as current financer\n\nCustomer must have a clear financial benefit, e.g 12.99% to 7.99%',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Semi-Remote',
              summary:
                'Excluded Postcodes\n\nNSW:\n2835/2836/2838/2839/2840/2878/2879/2898\n\nNT: \n0822/0852/0854/0860/0862/0872/0880/0885\n\nQLD:\n4454/4465/4467/4468/4470/4472/4474/4475/4477/4478/4479/4480/4481/4482/4486/4488/4489/4490/4491/4492/4493/4724/4725/4726/4727/4728/4730/4731/4732/4733/4735/4736/4801/4821/4822/4823/4828/4829/4830/4874/4875/4876/4890/4891/4892\n\nSA:\n5650/5651/5652/5653/5654/5655/5660/5661/5670/5671/5680/5690/5701/5720/5722/5723/5724/5731/5732/5733/5734\n\nTAS:\n7255/7256/7257\n\nWA:\n6346/6348/6356/6359/6429/6431/6434/6436/6437/6438/6440/6443/6445/6452/6537/6612/6635/6638/6639/6640/6642/6646/6705/6707/6710/6711/6712/6716/6728/6731/6733/6740/6751/6753/6754/6758/6760/6762/6765/6770/6798/6799',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nTypically real-time transfer, depending on the suppliers bank\n\nBefore Loan Documents:\nTax Invoice from Asset Supplier (& deposit slip with banking details, if supplier not accredited) - Please send through the dealership details so I can request this\n\nClient Direct Debit Details - Name of Account holder, BSB, Account Number\n\nRequired For Settlement:\nEvidence of property ownership (e.g. current rates notice, Property title search)\n\nCompleted and Signed Privacy Consent form All Individual Parties Required - Non Borrowing spouse is required to sign a Pepper Privacy Consent\n\nCertificate of Insurance showing "PEPPER ASSET FINANCE" as the financial interests\n\nPlease Note: Approval is valid for 30 days from the time of approval with no further documentation to be provided. To ensure we achieve settlement within the client’s expectation can you please send through a tax invoice or the dealership\'s contact details so we can arrange to begin the final stages.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension (100%)\nBonus/Commission (80%\nCarers Allowance (100%)\nChild Support (CSA) (100%)\nDepartment of Veteran's Affairs (100%)\nDisability Support Pension (100%)\nInterest/Dividend/Trust Income (100%)\nEnergy Supplement A&B (100%)\nFamily Tax A (100%)\nFamily Tax B (100%)\nMaternity Leave (100%)\nOvertime (100%)\nPension Supplement (100%)\nPharmaceutical Allowance (100%)\nRent Assistance 100%)\nRental Income (80%)\nSalary Sacrifice\nSelf Funded Retirees (100%)\nSuperannuation (100%)\nWidow Allowance (1005)\nWork Cover (80%)",
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nBank Statements:\nNot generally required, unless client receives Centrelink, or has payday enquiries evident on credit file\n\nProof of Income\nPAYG: 2x most recent and consecutive payslips\nSelf Employed: Most recent Individual Tax return and Notice of Assessment OR a letter from accountant accompanied by 3 months bank statements\nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement \n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nNon-Borrowing Spouse Pepper Privacy Consent form \nNon-borrowing spouse contact details\nx2 most recent and consecutive payslips \nSelf-Employed Non-Borrowing Spouse requires minimum 12mths employment with latest completed Individual tax return (all pages) & NOA',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '3 Tiers',
              summary:
                'Tier A: \nAsset-backed\nFulltime employed 3 yrs current job and stable residence\nAsset-backed & casually employed in the below industries for 12+ mths:\n\nNursing\nTeaching\nDoctor\nIT\nOR 3yrs+ in Mining industry\nEmployment continuity not applicable \n\nTier B:\nLong term renter or home buyer \nFull time employed  > 1 year (no more than 2 jobs in the last 3 years)\nConfirmable credit \nSubstantial Genuine cash savings (may request evidence)\n\nTier C: \nRenter/Boarder/living with parents\nShort term full time\nLong term casual or part time\nFirst time lends \nVisa applicants if not asset-backed',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Over $50,000 of Genuine savings will upgrade to Tier A \n\nClients who are living with parents/renting/boarding long term with long term full time employment, confirmable credit or genuine savings may be upgraded to Tier B .',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Typically needs to be either employer sponsored or permanent partner visa\n\nTo help assist with a smooth approval / assessment please provide the\napplicant’s passport upfront as this is required for all non-residents to\ncomplete a VEVO search.\n\n   • Visa applicants will all be classed as a Tier C, the only exception to\n   this would be a an applicant working as a Doctor, Nurse or Senior Position\n   with income > 150K & would need to show checkable credit to consider Tier B\n   • Applicants who are on an approved work visa. The visa must allow the\n   application to work for greater than 20 hours per week\n   • Spousal off set would not be accepted for visa applicants, they would\n   need to be added as a co-borrower\n   • We only accept temporary working visas, partner visas are not accepted\n   • Applicants with a work visa must repay the loan 2 months prior to the\n   expiration of their work visa. No residual value is allowed on a loan where\n   the applicant is on a work visa\n\nAcceptable Temporary Visa’s\n\n• Subclass 482 – Temporary Skill Shortage Visa.  The applicant must be employed by the sponsoring employer.  If the applicant is not the primary person noted on the visa, they do not have to work for the sponsor.  Check the applicants visa documents for full terms and requirements.\n• Subclass 489 – Skilled Regional (Provisional Visa).  The applicant must be residing in a location that meets their visa terms.\n• Subclass 491 – Skilled Work Regional (Provisional Visa)\n• Subclass 494 – Skilled Employer Sponsored Regional (Provisional) Visa\n• Subclass 403 - Pacific Labour Scheme\n \n\nUnacceptable Temporary Visa’s\n\n• Subclass 188 – Business Innovation and Investment (Provisional) Visa\n• Subclass 417 – Working Holiday Visa\n• Subclass 476 – Skilled Recognised Graduate Visa\n• Subclass 485 - Temporary Graduate Visa\n• Subclass 500 – Student Visa\n• All Bridging Visas and Subclasses',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'IT Helpdesk',
          type: 'Broker Support',
          email: null,
          phone: '1300667267',
          position: null,
        },
        {
          name: 'Credit and Settlements Team - Asset',
          type: 'Broker Support',
          email: 'assetcredit@pepper.com.au',
          phone: '1800737737',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support - Asset Finance',
          type: 'Customer Support',
          email: null,
          phone: '137377',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Emma Arzoumanian',
            type: 'Individual',
            email: 'earzoumanian@pepper.com.au',
            phone: '0434 268 604',
            position: 'BDM',
          },
          {
            name: 'Sargon Rezkin',
            type: 'Individual',
            email: 'srezkin@pepper.com.au',
            phone: '0412104039',
            position: 'BDM',
          },
          {
            name: 'Maj Hussein',
            type: 'Individual',
            email: 'mhussein@pepper.com.au',
            phone: '0420 279 973',
            position: 'BDM',
          },
          {
            name: 'Lisa Pericaud',
            type: 'Individual',
            email: 'lpericaud@pepper.com.au',
            phone: '0438190231',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Nicole Day',
            type: 'Individual',
            email: 'nday@pepper.com.au',
            phone: '0437 338 58',
            position: 'BDM',
          },
          {
            name: 'Sam Cowling',
            type: 'Individual',
            email: 'scowling@pepper.com.au',
            phone: '0491 942 971',
            position: 'BDM',
          },
          {
            name: 'Gina Giannakopoulos',
            type: 'Individual',
            email: 'ginag@pepper.com.au',
            phone: '0437 116 127',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Jane Meurer',
            type: 'Individual',
            email: 'jmeurer@pepper.com.au',
            phone: '0447545647',
            position: 'BDM',
          },
          {
            name: 'Jane Meurer',
            type: 'Individual',
            email: 'jmeurer@pepper.com.au',
            phone: '0447 545 647',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Nicole Hitch',
            type: 'Individual',
            email: 'nhitch@pepper.com.au',
            phone: '0490493580',
            position: 'BDM',
          },
          {
            name: 'Justin Van Der Van',
            type: 'Individual',
            email: 'jvandevan@pepper.com.au',
            phone: '0417 831 081',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Zoe Mylrea',
            type: 'Individual',
            email: 'z.mylrea@pepper.com.au',
            phone: '0437 427 801',
            position: 'BDM',
          },
          {
            name: 'Nick Dillon',
            type: 'Individual',
            email: 'ndillon@pepper.com.au',
            phone: '0437 427 801',
            position: 'BDM',
          },
          {
            name: 'George Patounas',
            type: 'Individual',
            email: 'gpatounas@pepper.com.au',
            phone: '0447583920',
            position: 'BDM',
          },
          {
            name: 'Mel Amai',
            type: 'Individual',
            email: 'mamai@pepper.com.au',
            phone: '0487 487 101',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Mel Amai',
            type: 'Individual',
            email: 'mamai@pepper.com.au',
            phone: '0487 487 101',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Plenti',
    logo: 'lender-logo-plenti',
    categories: ['prime'],
    'applicant-types': ['Commercial', 'Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '156248674096',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN Only',
              summary:
                'Tier 1 - ABN 2 yrs and GST 2 yrs\n\nTier 2 - ABN 2 yrs and Gst 1 yr\n\nTier 3 - 1 year ABN,\nGST not req - $40k Max Lend (if GST) $30k Max Lend (no GST)',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Age of asset not to exceed 12yrs at start of term\nAge of asset not to exceed 20 years end of term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Motor Vehicles Only',
              summary: 'Motor Vehicles under 4.5 tonnes that can be driven on a standard license',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: null,
              summary:
                '36mths - 50% Max balloon\n60mths - 35% Max balloon \n\n Balloons not applicable for loan terms above 60mths or tier 3 applicants. \nVehicles cannot be greater than 8 years old at the end of the loan term, or greater than 4yrs old at the start of the loan term to be eligible for balloon payments',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'No Bankruptcies accepted',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: "Plenti won't fund beauty equipment",
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Plenti Finance Pty Ltd',
              summary: 'Interested Party to be listed as:\n\n"Plenti Finance Pty Ltd"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund classic vehicles',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary:
                'Minimum Comp score of 500\n\nTier 3 applicants need atleast 1 applicant/guarantor to have a minimum of 650 comprehensive\n\nCompanies need min score of 500\n\nAge of credit file must be at least 12 months',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'No',
              summary: 'No adverse to be on file',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to see more',
              summary:
                'If not asset backed:\n\nPrivate Sale - No set deposit requirements, LVR Under 90%\nDealership Sale - Min 20% Deposit',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                "Plenti DON'T have a Full Doc policy. If the applicant doesnt qualify into any of their Tiers, then they won't look at the applicaiton, even with financials.\n\nTrusts Applications:\n\nCertified Trust Deed - must be certified and signed. The first page can be certified, the entire deed is not required to be certified\nCertification Checklist:\n\nMust have Certifiers full name\nMust be signed\n Must be dated\nMust be a certified copy of the original",
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a Self-Dec application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Loan terms >36 months: \n2 monthly payments in the first 24 months\n\nLoan terms  < 36 months: \n1 monthly payment up until the first halfway point of the loan\n\n\nNo early termination fee after the first two years on all loans',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: '0.5% Discount on qualifying vehicles',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Case by Case',
              summary: 'Run the scenario past BDM before submission',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'No',
              summary: 'Grey Imports are not acceptable assets',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'See More',
              summary: 'Maximum of 2 directors as guarantors',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: NIL\nMax: $125,000',
              summary:
                'Minimum and Maximum lend amounts are based on the applicants overall risk profile\n\nTier 1 \n$0 - $125,000\n\nPrivate Sales: $100,000\nNon-Asset Backed: $100,000\n\n\nTier 2\n$0 - $100,000\n\nTier 3\n $0 - $40,000 if GST registered. \n$0 - $30,000 if not GST Registered',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 36 Months\nMax: 84 Months',
              summary: 'Minimum - 36 Months \nMaximum - 84 mths\nOR\n Max 60 Months if Tier 3',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Self-Dec',
              summary:
                'Plenti offer a Self Dec policy, meaning no financial documents are required, however sales figures need to be declared, and must show servicing.\n\nPlease consult the Plenti Matrix PDF in the Plenti Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Max 150%',
              summary:
                'Asset-Backed Applicants\n\nDealer sale - 150%\nPrivate sales - 130%\nRefinance - 130%\nTier 3 - 130%\n\nNon-Asset Backed Applicants\n\nUnder 90% or 20% deposit for dealership sales',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'No',
              summary: 'Only one Motor Vehicle per loan.',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'PAYG Chattel Mortgage not accepted',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'No',
              summary: "Plenti won't fund Prime Movers",
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Vehicle must be either VERIMOTO or OLASIO verified.\n\nDuring the inspection process, the seller will provide:\nRego \nLIcence\n Proof of Bank account\nPhotos of the vehicle\nPayout letter (if applicable)\n\nThe seller will also need to sign an invoice - this is sent from the Plenti platform when all details are entered - electronically signed',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Minimum 6mths clean repayment history\n Must be registered for GST\nCurrent Loan term must be running for minimum 12mths\n Max 130% LVR for all refinancing',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary: "Vehicles can't be used for Taxi/Rideshare",
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'No',
              summary: 'Plenti does not offer a sale and buyback option.',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Plenti will accept property owned by the spouse for asset backing to qualify for the Property Owner rates. Must be the principal place of residence for the applicant\n\nNon asset backed credit assessment criteria will apply:\n• Comparable credit to reference running for at least 12 months - can also used loans paid out within 6 months\n• LVR under 90%, or 20% deposit for dealership sales',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'No start-up policy available',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'Aus/NZ Citizen or Permanent Residents only',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Can be included, must fit within LVR.',
            },
          },
        },
      },
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            secured: {
              label: 'Minimum 21+',
              summary: 'Applicant must be atleast 21 years old',
            },
            unsecured: {
              label: 'Expand to See More',
              summary: 'No Minimum age but must have a credit file older than 12 months',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Maximum 20 years end of term\n\nVehicle no older than 12 years at the start of the loan term',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: '12 months',
              summary: 'Credit file must be established and atleast 12mths old',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary:
                'Motor Vehicles\n\nOnly available to Tier 1 & 2 applicants:\nCaravans\nCamper Trailers\nMotorbikes',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'More than 3 direct debit dishonours on the 90 days bank statements\n\nNew drawdowns on personal loans/paydays in last 60 days\n\n More than 25% of monthly income in high risk transactions (gambling, cash withdrawals)\n\nLess than $30k gross income \n\nCredit File less than 12mths old',
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Ballons are available and are based on the length of the loan term \n\nBalloons not applicable to loan terms above 60mths\n\nVehicle must be less than or equal to 8 years old at the END of the loan term to qualify. \n\nMax Balloons:\n24-36mths - 50% max balloon\n37-48mths - 45% max balloon\n49-60mths - 35% max balloon\n60mths+ - 0%',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: '< 8 Dishonors',
              summary:
                'Bank Statements must be provided on all submissions, and is reviewed for all deals\r\n\r\nNon financial collections activity is grounds to workshop\r\nNo debt collection activity\r\nRegular or large cash withdrawals not to exceed 50% of net monthly income\r\nRegular or large gambling transactions not to exceed 50% of net monthly income\r\nWill consider up to 8 direct debit dishonours on a 90 day statement\r\n\r\nApplication may still be considered if the above is not met, Contact BDM to workshop',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Not required for Tier 1 & 2 Products.\n\nRequired If:\nQuotes as Tier 3\nApplicant is self-employed\nApplicant is receiving Centrelink Payments\n\nIf Required:\n no more than 2 dishonours over 90 day period (same day = 1)\nNo active debt collection activity\nGambling not to exceed 50% of net income (if regular or large transactions)\nIf an applicants general living expenses are much greater on the BS than declared or HEMS, credit will use the higher amount',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Will check Bankruptcy Register and Decline (Including Part IX)',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must have another source of income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Plenti Finance Pty Ltd"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must not have any court actions recorded on credit file',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Maximum 2',
              summary:
                'More than two enquiries in close proximity prior to Plenti without confirmation of approvals at these lenders will affect appetite',
            },
            unsecured: {
              label: '< 3',
              summary: 'More than 3 enquiries within the past 60 days is an automatic decline',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 525 OneScore',
              summary:
                'Applicants Credit score will affect tiering\n\nTier 1 - 750 after inquiry \nTier 2 - 600 after inquiry \nTier 3 - 525 after inquiry.  \n\nWill use Equifax OneScore\n\nMinimum 600 for Caravans & Motorcycles\n\n*Asset backed clients with credit score <600 are subject to Tier 3 LVR and max lend',
            },
            unsecured: {
              label: 'Minimum 400 OneScore',
              summary:
                "Will use Equifax One Score \n\nMinimum score of 400 (after enquiry) is required.\nBest to quote in their system, if the client doesn't quote, contact your BDM to workshop\nWill also do an Illion Credit Check",
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: '< 100% net annual income',
              summary: 'Not to exceed 100% of net annual income',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid Non-Financial Only',
              summary: 'Paid NON Financial ONLY\n\nUtility default must be older than 12mths and >$1,000',
            },
            unsecured: {
              label: 'Paid Only',
              summary: 'No court judgments \n\nNo unpaid defaults\n\nPaid defaults <$1000 telco and utility only',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Drivers licence required\nLearner, P1, P2 and Full License holders only\n\nLearner motorcycle license accepted if asset is LAMS approved',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            secured: {
              label: 'Nil',
              summary: 'Plenti has no early termination fees for secured asset loans.',
            },
            unsecured: {
              label: 'Nil',
              summary: 'No early payout fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: '0.5% discount applies for qualifying battery electric and plug-in hybrid vehicles',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full time: \nMinimum 3 months\n\nPart time: \nMinimum 6 months\n\nCasual:\nMinimum 12 months \nApplicant must be working an average of 30 hours per week\n\nSelf employed: \nMinimum 12 Months \nMust be earning a minimum of $35,000 annually\n\nApplicant will require a signed employment contract of new job. \nWill not settle until first Payslip',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Minimum employment length requirements:\n\nFull time - Minimum 3 Months\nPart time - Minimum 3 Months\n Casual - Minimum 6 Months\nFixed Contract - Minimum 6 Months\nSelf Employed - Minimum 12 months of Individual Tax Returns\n\nApplicant must make a minimum of $30,000 Gross per year\n\nShort employment periods may be considered for strong applicants, Contact BDM to workshop if required',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Will provide first time lending\n\nApplicants Credit file needs to be at least 12 months old (telco or BNPL accounts)',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Thin files, or no active credit file may be eligible for a $15k max lend',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'No',
              summary: 'Joint Applications are not accepted\n\nPartner pay is taken as declared (no evidence required)',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$2,000 - $50,000',
              summary:
                'Loan amounts between $2,000 - $50,000 are acceptable\n\nBoarding/Living with parents:\nMax loan amount typically $15k unsecured',
            },
            secured: {
              label: '$5,000 - $125,000',
              summary:
                '$5,000 - $125,000 (MOTOR VEHICLES)\n$5,000 - $110,000 (CARAVAN)\n$5,00 - $50,000 (MOTORCYCLE)\n\nNot Asset Backed or Private Sales: Max Lend $100,000\n\nTier 3: Max Lend $40,000\n\n Boarders: Maximum lend $30,000\n\nAsset backed custoemrs with Equifax <600: Max Lend $40,000',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Plenti will fund for the following purposes:\n\nVehicle Purchase\nHome Improvement\nDebt Consolidation\nMedical Expenses\nHouse Deposit (Co-Fund) - max of 4 times evidenced savings\nHoliday and Weddings will be considered but need to be workshopped with BDM\nNo business or Investment purpose\n\nPlenti will not fund for the following purposes:\n\nForeign investment and transfers\n Legal lending\nNegative equity on property transactions\nHELP debt consolidation \nTax Debt',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24 - 84mths',
              summary: 'Minimum 24 Months \nMaximum 84 Months\n\nTerms  available in 6 month intervals',
            },
            unsecured: {
              label: '24-60 Months',
              summary: 'Loan periods between 24 and 60 Months in 12 month increments are acceptable',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Max 140%',
              summary:
                'Maximum LTV is based on applicants risk tier.\n\nTier 1, 2 (DEALER):\nMaximum LTV 180% of NAF\n\nTier 1, 2 (PRIVATE):\nMaximum LTV 150% of NAF\n\nTier 1,2 (Refi)\nMaximum LTV 130% of NAF\n\nTier 3\n150%',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: '$5,000 max negative equity\nMust meet standard LVR rules per Tier/Sale Type',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Plenti does not allow for joint applications\n\nTo split expenses with partner, will need to provide x2 most recent partner payslips (original PDF versions)\n\nEmployment contract to be provided if spouse is new in job\n\nWill split mortgage expense if joint on Credit file',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'No',
              summary: 'Any pay advance is an automatic knockout',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'No',
              summary:
                'No Pay day loan  activity or pay day inquiry in last 6 months\n\nIf payday enquiry is present within the last 24mths, bank statements will be required',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Allows Applicants with existing payday loans\n\nApplicant can have up to 2 current payday loans if their credit score is above 540\n If score is below 540, 1 active payday loan allowed',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'N/A',
              summary: 'Monthly Only',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'M',
              summary: 'Monthly',
            },
            unsecured: {
              label: 'M',
              summary: 'Monthly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Monthly',
              summary: 'Monthly (direct debit only)',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Vehicle must be VERIMOTO verified \n\nPrivate seller is provided with a link from Verimoto/Olasio and needs to provide:\n\nClear copy of vendor Drivers License (front and back)\nSelfie photo holding ID to confirm identity\nPhoto of each side of asset (including front and back)\nPhoto of odometer\nPhoto of VIN plate \nPhoto of registration plate \nPhoto of interior (front and back)\nCurrent Registration Certificate\nClear PPSR (Verimoto will complete this)\nCurrent Payout Letter (if applicable)\n\nPLEASE NOTE: Photos of asset must be taken in real time, while the private seller is with the asset, otherwise they will not be accepted.\n\nMust also provide: \nDigitally Signed private sale tax invoice \n\nNodifi to send Verimoto link & Private Sale Invoice to vendor',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Minimum of 6 months clean repayment history\n\nPlenti will not refinance.\nRates >15.99% \nCustomer must be Tier 1 or 2\n\nWill not refinance loans from: \nFox Symes\nFinance One\nAFS Automotive Finance\nMoney 3\n Greenlight Auto\nAuto Credit Now\nAffordable Car Loans',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'Semi-Remote',
              summary:
                'Excluded Postcodes\n\nNSW:\n2836/2838/2839/2840/2878/2879/2898\n\nNT:\n822/852/854/860/862/872/880/885\n\nQLD:\n4454/4465/4467/4468/4470/4472/4474/4475/4477/4478/4479/4480/4481/4482/4486/4488/4489/4490/4491/4492/4493/4724/4725/4726/4727/4728/4730/4731/4732/4733/4735/4736/4801/4821/4822/4823/4828/4829/4830/4874/4875/4876/4890/4891/4816\n\nSA:\n5650/5651/5652/5653/5654/5655/5660/5661/5670/5671/5680/5690/5701/5720/5722/5723\n5724/5731/5732/5733/5734\n\nTAS:\n7255/7256/7257\n\nWA:\n6346/6348/6356/6359/6429/6431/6434/6436/6437/6438/6440/6443/6445/6452/6537/6612/6635/6638/6639/6640/6642/6646/6705/6707/6710/6711/6712/6716/6728/6731/6733/6740/6751/6753/6754/6758/6760/6762/6765/6770/6798/6799',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Current arrears on any active credit contract \n\nRHI 1 = Can be considered and will quote\nIf the most recent is a 1, we need to prove that its paid and up to date. We will not consolidate a debt thats currently in arrears. Please provide a payment recipet/statement\n\nRHI 2 = If in L3m this will auto decline\nIf an applicant has multiple periods of going 0,1,2,1,1,1,2 etc so >1 2 in a 24mth period our appetite may be reduced as this shows customer consistently has challenges paying facilities\n\nRHI 3 = will decline automatically \nThese applicants have been over 3 months late on a facility, these should not be considered unless its >18mths ago, the applicant has a perfect file other than this, is asset backed, over 100k income, suitable purpose, perfect banking etc\n\nRHI 4 = declined. This client is over 3mths late on their payment \n\n\n (RHI>2 in last 12 months)\nNo credit contracts currently in hardship or arrears\nNo new drawdowns on personal loans/paydays in last 60 days',
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary: 'Typically used if profile is not the strongest - the loan cannot exceed the value of the asset',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer:\nTypically real-time transfer depending on time of settlement\n\nPlenti requires all settlement documents upfront before Loan Documents are issued. Once loan documents have been signed, the application settles almost straight away.\n\nBefore Loan Documents & Settlement:\nConfirmation of the customers direct debit account – Account name, BSB, Acc Number \n\nAfter these are received, we can send them to Plenti to generate loan documents. These will then be sent directly to the client to be signed electronically. Once completed, documents are automatically sent electronically back to Plenti to settle the loan.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nTypically real-time transfer, however, depends on what time it settles. If too late in the day, will be an overnight transfer.\n\nPlenti requires all settlement documents upfront before Loan Documents are issued. Once loan documents have been signed, the application settles almost straight away.\n\nBefore Loan Documents:\nTax invoice from the dealer – Please send through the dealer details.\n\nDealership Bank Verification - Dealer deposit slip \n\nCertificate of currency for a comprehensive insurance policy, listing "Plenti Finance Pty Ltd" as the interested party and showing a vehicle identifier.\n\nConfirmation of the customers direct debit account – Account name, BSB, Acc Number \n\nAfter these are received, we can send them to Plenti to generate loan documents. These will then be sent directly to the client to be signed electronically. Once completed, documents are automatically sent electronically back to Plenti to settle the loan.\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Allows the following income types to be considered for supplimental income:\n\nAged Pension\nBonus/Commission (60%)\nDepartment of Veteran's Affairs\nDisability Support Pension\nEnergy Supplement A&B\nFamily Tax A\nFamily Tax B\nLarge Family Supplement\nOverseas Income\nOverseas Pension\nOvertime (75%) \nPension Supplement\nPharmaceutical Allowance\nRent Assistance\nRental Income (80% gross)\nSalary Sacrifice (100%)\nSelf Funded Retirees\nSickness Allowance\nSuperannuation\nWidow Allowance\nSecond Job (100%)",
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Employment Income\n\nSecond Job -100%\nOvertime - 75%\nRental Income - 80% (gross)\nSalary Sacrifice - 100%\nContract Income - 100%\nBonus/Commission Income - 60%\n\nOther Income\n\nOverseas Pension - 90%\nOld Age Pension -100%\nFamily Tax A (Children <13) - 100%\nFamily Tax B - 100%\nPension Supplements - 100%\nVeteran Affairs Pension - 100%\nDisability Support Pension - 100%\nCentrelink for CSA - 100%\n\nIncome Not Considered\n\nFamily Maintenance\nFamily Allowance\nNew Start Allowance\nWorkers Compensation\nCarers Allowance\nMaternity/Paternity Leave\nParenting Payments',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPayslips: 2x most recent and consecutive payslips \nBank Statements: 90 days illion bank statements - Nodifi will send client illion link via SMS\nSelf Employed: Last 90 days bank statements & last 2 years Individual Tax Return & NOA\nRental Income: Current signed rental lease agreement \nCentrelink: Most recent Centrelink Income Statement \n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSelf declared income - no payslips or proof of income needed',
            },
            secured: {
              label: 'Expand for Full List',
              summary:
                "Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nBank Statements:\nOnly required for Tier 3 clients, or if requested by the lender\n\nProof of Income\nPAYG: 2x most recent and consecutive payslips - will only accept original PDF's\nSelf Employed: Most recent Individual Tax return and Notice of Assessment, accompanied by 3 months bank statements\nRental Income: 2x most recent rental invoices OR current signed rental lease\nCentrelink: Most recent Centrelink Income Statement & 3 months bank statements\nTier 3 profile: 3months bank statements and x2 most recent & consecutive payslips\n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nx2 most recent & consecutive payslips",
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '3 Tiers',
              summary:
                'Asset Backed\nTier 1\n\nAsset backed customers with credit score <600 are subject to Tier 3 LVR and max lend \r\n\nNon-Asset Backed\nTier 1 - Min Equifax Score 750 \nTier 2 - Min Equifax Score 600\nTier 3 - Min Equifax Score 525\n\nBoarders are classified as Tier 3',
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: 'Will not allow tier upgrades',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Specific Visas Only',
              summary:
                'Currently accepting\n\n100, 101, 102, 103, 114, 115, 116, 117, 119, 120, 121, 124, 132, 143, 151, 155, 157, 176,\n186, 187, 188, 189, 190, 200, 201, 203, 204, 482, 491, 494, 801, 802, 804,\n835, 836, 837, 838, 857, 858, 864, 866, 887, 888, 890, 891, 892, 893\n\n\nLoans must be paid out 6mths prior to visa expiry',
            },
            unsecured: {
              label: 'Yes',
              summary:
                'Must be an AU or NZ citizen, on a permanent residency visa, or have a temporary visa of an acceptable class (482, 489, 491, 494, 188).\n\nFor the 482 & 494 visas, ensure the sponsor is the current employer. \n\nAll loans must have an end\ndate 6 months before the expiry of the Visa.',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'brokers@plenti.com.au',
          phone: '1300889332',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'contact@plenti.com.au',
          phone: '1300768710',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Jiarn Ruscito',
            type: 'Individual',
            email: 'jiarn.ruscito@plenti.com.au',
            phone: '0484581094',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Luke Lipovac',
            type: 'Individual',
            email: 'luke.lipovac@plenti.com.au',
            phone: '02 8294 7087',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Tayla Cutri',
            type: 'Individual',
            email: 'tayla.cutri@plenti.com.au',
            phone: '0428 865 892',
            position: 'BDM - Asset - Non BID Broker',
          },
          {
            name: 'Derek Portelli',
            type: 'Individual',
            email: 'derek.portelli@plenti.com.au',
            phone: '0499 254 012',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        Tasmania: [
          {
            name: 'Jiarn Ruscito',
            type: 'Individual',
            email: 'jiarn.ruscito@plenti.com.au',
            phone: '0484581094',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Luke Lipovac',
            type: 'Individual',
            email: 'luke.lipovac@plenti.com.au',
            phone: '02 8294 7087',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Tayla Cutri',
            type: 'Individual',
            email: 'tayla.cutri@plenti.com.au',
            phone: '0428 865 892',
            position: 'BDM - Asset - Non BID Broker',
          },
          {
            name: 'Derek Portelli',
            type: 'Individual',
            email: 'derek.portelli@plenti.com.au',
            phone: '0499 254 012',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        'New South Wales': [
          {
            name: 'Dean Dennis',
            type: 'Individual',
            email: 'dean.dennis@plenti.com.au',
            phone: '0424012190',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: "Jack O'Sullivan",
            type: 'Individual',
            email: 'jack.osullivan@plenti.com.au',
            phone: '0420631617',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Ciaran Fitzsimons',
            type: 'Individual',
            email: 'Ciaran.fitzsimons@plenti.com.au',
            phone: '0406 998 744',
            position: 'BDM - Asset - Non BID Broker',
          },
          {
            name: 'Samuel Tate',
            type: 'Individual',
            email: 'samuel.tate@plenti.com.au',
            phone: '0451 423 039',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        'South Australia': [
          {
            name: 'Jacob Fort',
            type: 'Individual',
            email: 'jacob.fort@plenti.com.au',
            phone: '0282945063',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Natasha Paszyn',
            type: 'Individual',
            email: 'natasha.paszyn@plenti.com.au',
            phone: '0403 553 743',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Moey Ahmed',
            type: 'Individual',
            email: 'moey.ahmed@plenti.com.au',
            phone: '0423 231 898',
            position: 'BDM - Asset - Non BID Broker',
          },
          {
            name: 'Bridie Stouppos',
            type: 'Individual',
            email: 'bridie.stouppos@plenti.com.au',
            phone: '0438 603 970',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        'Western Australia': [
          {
            name: 'Jacob Fort',
            type: 'Individual',
            email: 'jacob.fort@plenti.com.au',
            phone: '0282945063',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Natasha Paszyn',
            type: 'Individual',
            email: 'natasha.paszyn@plenti.com.au',
            phone: '0403 553 743',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Anthony Ross',
            type: 'Individual',
            email: 'anthony.ross@plenti.com.au',
            phone: '0411 237 244',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        Queensland: [
          {
            name: 'Rhys Smith',
            type: 'Individual',
            email: 'rhys.smith@plenti.com.au',
            phone: '02 8294 9345',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Kelly Mullen',
            type: 'Individual',
            email: 'kelly.mullen@plenti.com.au',
            phone: '0450 252 546',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Anthony Ross',
            type: 'Individual',
            email: 'anthony.ross@plenti.com.au',
            phone: '0411 237 244',
            position: 'BDM - Asset - Non BID Broker',
          },
        ],
        'Northern Territory': [
          {
            name: 'Rhys Smith',
            type: 'Individual',
            email: 'rhys.smith@plenti.com.au',
            phone: '02 8294 9345',
            position: 'Relationship Manager - (Personal Loans and BID Broker Asset)',
          },
          {
            name: 'Kelly Mullen',
            type: 'Individual',
            email: 'kelly.mullen@plenti.com.au',
            phone: '0450 252 546',
            position: 'BDM - (Personal Loans and BID Broker Asset)',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'PROSPA',
    logo: 'lender-logo-prospa',
    categories: [],
    'applicant-types': ['Commercial'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '121148324499',
    facets: {
      commercial: {
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: '0%-3.5%',
              summary:
                'Line of Credit ($2K-$150K)\n0%\n\nSmall Business Loan ($5-$150K)\n3.5%\n\nBusiness Loan+ ($150k-$500K)\n3%',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '1%-4%',
              summary:
                'Line of Credit ($2K-$150K)\nNew customer: 3% of facility size on 1st draw\nRepeat referral: 2% of facility size on 1st draw\nTerm extension: 1% of the average drawn balance over the first term of the facility\n\nSmall Business Loan ($5-$150K)\nNew customer: 4%\nRepeat referral: 2% \n\nBusiness Loan+ ($150k-$500K)\nNew customer: 4%\nRepeat referral: 2%',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'minimum 300 Guarantor / Director',
              summary: 'minimum 300 Guarantor / Director',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Case by Case',
              summary: 'Case by Case',
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Adult Industries\nPhysical auction house (online Auction house permitted)\nDebt collection agenices/ debt purchasers\nDirect marketing - telemarketing, fundraising mail order, direct-mail, pyramind sale chemes etc\nfreight forwarding and customs clearing services\npanel beaters/autobody repairs\npawn shops\nresidential property development\nstockbroking or investment businesses\ntattoo studios, firearm dealers, foriegn currency exchange services, gambling related industries, not for profits,\ntaxi/ridesharing\nticket resellers/entertainment sales\nvehicle glass tinting\nvehicle wrecking yards',
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: '6 months statements (illion or PDF)',
              summary: '6 months statements (illion or PDF)',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$2,000 to $500,000',
              summary: '$2,000 to $500,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary:
                'Line of Credit\nWeekly Service Fee: 0.046% of facility limit per week\n\nSmall Business Loan ($5-$150K)\n$0\n\nBusiness Loan+ ($150k-$500K)\n$0',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'See More',
              summary:
                'Refer to BDM - basic guide: ATO debt, BAS debt, Hire Staff, New equipment/tools/machinary, Marketing expenses, build a website, Cashflow maintanence, premises expansion or relocation, purchase stock inventory. Any worthwhile business purpose',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: '3-36 months',
              summary: '3-36 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Expand to see more',
              summary: '• Business Loan\n• Business Line of Credit',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: 'See More',
              summary: '$6,000 per month',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'W',
              summary: 'Weekly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Term loan - 1.5% of the remaining principal balance at time of payout, none on Line of credit',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Business Loan\n7.99% to 26.99%\n\nLine of Credit\n19.99% to 32.99%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Business Loan\nAnnual Simple Rate\n\nLine of Credit\nAnnual Percentage Rate',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Directors Guarantee',
              summary: 'Directors Guarantee\nloans above >$150,000 require GSA on company',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'See More',
              summary: '80% to 300% of the average monthly turnover',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'See More',
              summary: 'min 6 months (3 months if purchased an established business)',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'partners@prospa.com',
          phone: '1300964808',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'info@prospa.com',
          phone: '1300882867',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Prerna Mehta',
            type: 'Individual',
            email: 'prerna.mehta@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Ben Howell',
            type: 'Individual',
            email: 'ben.h@prospa.com',
            phone: '1300 964 808',
            position: 'Senior BDM',
          },
          {
            name: 'Amy Li',
            type: 'Individual',
            email: 'amy.li@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Amy Zhang',
            type: 'Individual',
            email: 'amy.zhang@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Rohan Cubis',
            type: 'Individual',
            email: 'rohan.cubis@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Prerna Mehta',
            type: 'Individual',
            email: 'prerna.mehta@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Ben Howell',
            type: 'Individual',
            email: 'ben.h@prospa.com',
            phone: '1300 964 808',
            position: 'Senior BDM',
          },
          {
            name: 'Amy Li',
            type: 'Individual',
            email: 'amy.li@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Amy Zhang',
            type: 'Individual',
            email: 'amy.zhang@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
          {
            name: 'Rohan Cubis',
            type: 'Individual',
            email: 'rohan.cubis@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Brianna Lason',
            type: 'Individual',
            email: 'Brianna.lason@prospa.com',
            phone: 'Brianna Lason',
            position: 'BDM',
          },
          {
            name: 'Matt Cox',
            type: 'Individual',
            email: 'matt.cox@prospa.com',
            phone: 'Brianna Lason',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Jaime Aplin',
            type: 'Individual',
            email: 'Jaime.aplin@prospa.com',
            phone: 'Jaime Aplin',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Jaime Aplin',
            type: 'Individual',
            email: 'Jaime.aplin@prospa.com',
            phone: 'Jaime Aplin',
            position: 'BDM',
          },
          {
            name: 'Maya Peranovic',
            type: 'Individual',
            email: 'maya.peranovic@prospa.com',
            phone: '1300 964 808',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Karl Lawrence',
            type: 'Individual',
            email: 'karl.lawrence@prospa.com',
            phone: 'Jaime Aplin',
            position: 'BDM',
          },
          {
            name: 'Pete Birrell',
            type: 'Individual',
            email: 'pete.birrell@prospa.com',
            phone: '1300964808',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Karl Lawrence',
            type: 'Individual',
            email: 'karl.lawrence@prospa.com',
            phone: 'Jaime Aplin',
            position: 'BDM',
          },
          {
            name: 'Pete Birrell',
            type: 'Individual',
            email: 'pete.birrell@prospa.com',
            phone: '1300964808',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'RESIMAC',
    logo: 'lender-logo-resimac',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '107378895515',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary: 'Full Doc / Lite Doc - 12 months ABN/GST Registered \n\nLow Doc - 24 months ABN/GST Registered',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Trucks >4.5T: maximum 25 years\nTrailers: maximum 30 years\nAll other Assets: 20 years old at End of Term\n\nClassic cars acceptable - rate loading applies\n\nLow Doc: Max 12 Years EOT for >$150k',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Motor vehicles\nPassenger Vehicles\nLight Trucks\nLight Commercial Vehicles (Motorbikes, Vans, Utes)\nClassic Cars\n\nPrimary assets\nHeavy Trucks > 4.5T GVM\nTrailers\nCaravans\nBuses & Coaches\nSmall Yellow Goods & Excavators\nConstruction & Earth Moving Equipment\nFarming & Agriculture\nMaterials Handling & Access Equipment\nPrime Movers\n\nSecondary assets\nGenerators & Compressors\nEngineering & Toolmaking\nMedical Equipment\nWoodworking & Metalworking Equipment\nCNC & Edge Benders\nLandscaping & Groundskeeeping (motorised only)\nAttachments for Earthmoving Machinery\nGPS units (must be detachable)\n\nTertiary assets\nIT Hardware\nAudio Visual\n Conveyors\nWine & Beer Industry & Processing\nSkip Bins\nMedical Lasers',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Balloons allowed for most asset types with the following loan term and residual values: \n\nMotor Vehicle <4.5T - New & 1 year:\n12-24mth term = 50%\n36-48mth term = 45%\n60mth term = 40%\n\nMotor Vehicle <4.5T - 2 & 3years:\n12-36mth term = 40%\n48mth term = 35%\n60mth term = 30%\n\nMotor Vehicle <4.5T - 4 & 5years:\n12-24mth term = 35%\n36mth term = 30%\n48mth term = 25%\n60mth term = 20%\n\nMotor Vehicle <4.5T - 6-10years:\n12-36mth term = 30%\n48mth term = 20%\n60mth term = 10%\n\nMotor Vehicle <4.5T - 11-20years:\n12-36mth term = 20%\n48-60mth term = 10%\n\nMotor Vehicle <4.5T - Classic/Vintage = PoA \n\nLight-Commercial Motorvehicle or Truck <4.5T - New & 1yr:\n12-24mth term = 50%\n36mth term = 45%\n48mth term = 40%\n60mth term = 30%\n\nLight-Commercial Motorvehicle or Truck <4.5T - 2-5years\n12-24mth term = 40%\n36mth term = 30%\n48mth term = 25%\n60mth term - 20%\n\nOn Road Motorbike - New & 1year\n12-24mth term = 40%\n36mth term = 35%\n48mth term = 30%\n60mth term = 20%\n\nOn Road Motorbike - 2&3years\n12-36mth term = 25%\n48mth term = 20%\n60mth term = 10%\n\nBus/Trailers/ Truck over 4.5t new 5 years\n12-24mth term = 45%\n36mth term = 40%\n48mth term = 35%\n60mth term = 30%\n\nBus/Trailers/ Truck over 4.5t 6-10 years\n12-24mth term = 35%\n36mth term = 30%\n48mth term = 25%\n60mth term = 20%\n\nBus/Trailers/ Truck over 4.5t new 11+ years\n12-24mth term = 20%\n36mth term = 10%\n48mth term = 25%\n60mth term = 0%\n\nATV/Caravan/Boats/PWC\n24-24mth term = 20%\n36-48mth term = 15%\n60mth term = 10%\n\nYellow Goods:\n12-24mth term = 50%\n36mth term = 45%\n48mth term = 40%\n60mth term = 30%\n\nOther Equipment:\nNo balloon without level 4 DLA or above authority \n\nAs always, balloon to be acceptable to credit assessor  based on asset age and value.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Previously Bankrupt (including Part 9 Bankruptcy) Applicants can be considered if Bankruptcy was finalised more than 10 years ago.',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund Beauty Equipment',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Resimac Asset FInance',
              summary: 'Interested Party to be listed as:\n\n"Resimac Asset Finance"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund classic vehicles. Confirm application with BDM prior to submission',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary:
                "Dislike anymore than 2 enquiries within 90 days of them seeing the application as they prefer to the the 'first choice'.\n\nAnymore than this they will deem the applicant 'Hungry' for credit and require further documents.",
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Credit score report required, preference is scores >550 for Low-doc. \n\nLite or Full Doc applications if clients score is under 550 will be considered, but more information may be requested for low scores.',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Equifax VSA 2.0\n(close to negative data score)',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Paid defaults may be considered if:\nMaximum of 2\nUp to $2000 total\nNon finance related\n\nAnything outside of this, call BDM to workshop.',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'For Non property owners',
              summary:
                'Deposit only required if applicant is not a property owner\n\nMinimum deposit requirements are based on the asset type:\n\n• Minimum 10% deposit required for Motor Vehicles\n • Minimum 20% deposit required on all other assets',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Most recent Financial statements \nincluding Accounts Recievable and Accounts Payable\n• Current ATO portals showing last 12 months\n• 2 most recent BAS statement\n• 90 days business bank statements',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'See More',
              summary:
                'No Doc\nNo financial documentation requested as part of a No Doc application\nAsset and Liability Statement\n\nLite-Doc\n12 months running ATO Portal\n2 most recent BAS statements',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '30% of the outstanding interest plus $150 admin fee',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'Yes',
              summary: '0.30% discount',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fund exotic vehicles like Ferraris, Lamborghinis etc',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Grey Imports Allowed',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary:
                'All directors, and all shareholders >40% must guarantee.\n\nShareholders <40% not required to guarantee\n\nAsset holding compnay borrowers acceptable with trading company guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $10,000\nMax: $2,000,000',
              summary:
                "Minimum and Maximum lend amounts are based on the application type\n\n\nLOW DOC\nMotor Vehicles\n$10,000 - $150,000\n\nPrimary Assets\n$10,000 - $250,000 (max $150k if not asset backed)\n\n Secondary Assets\n$150,000\n\n Tertiary assets\n$100,000\n\n\nLITE DOC\nMotor Vehicles\n$10,000 - $250,000\n\n Primary Assets\r\n$10,000 - $350,000\n\n Secondary Assets\n$175,000\n\n Tertiary assets\n$125,000\n\n\nFULL DOC\n$450,000 - all assets\n\nExposure Limits\nSME: $10,000 - $500,000\n Large Corporate: $750,000\nPrivate School, club, assoc: $500,000\nRate 'A' by S&P or A2 by Moodys: $2,000,000\nGovernment Entities: $2,000,000",
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 60 Months',
              summary: 'Minimum 12 Months \nMaximum 60 Months\n\nWill go to 84 months on Electric Vehicles',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc, and Low-Doc',
              summary:
                'Resimac offer both a No Doc policy, and a Low-Doc policy, both have different maximum loan amounts. \n\nUnder the no Doc policy, No financial documents or figures are required for approval.\n\nUnder the Low Doc policy, most recent BAS, and 12 months ATO portal are required, and the maximum loan amount is higher than their No-Doc Policy\n\nPlease consult the Resimac Matrix PDF in the Resimac Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '130%',
              summary: 'Based on internal Valuation',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Up to 4 assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: "Resimac won't lend to PAYG applicants for a Chattel Mortgage",
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Resimac will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Resimac will require from the seller:\n\nRequired up front\n• Identification\n• Registration \n• Proof of bank details\n• Payout letter (if applicable)\n\nObtained at settlement by Resimac via Olasio App:\n• 6 x photos of the car\n• Signed private sale invoice',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Balloon and mid term refinance available.\n\nBallon refinance can be Low Doc\n\nMid term refinance can only also be considered on low doc basis\n\nNeed to provide a 12 month loan statement on the loan being refinanced shwoing good conduct.\n\nRefinance of other financiers' balloon now accepted, with a statement showing good repayment history",
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'See More',
              summary:
                "Resimac WON'T fund the following equipment:\n\nFixtures and Fittings\nCool Rooms & Spray Booths\nIntangible Assets\nRefridgeration\nGym Equipment\nHospitality Equipment\nSoftware\nScaffolding & Temp Fencing\nFood Trucks\nArtwork\nVending and gaming machines\nLivestock\nRideshare and Taxis\nDemountables and shipping containers\nRacking\nOffice Furniture\nGPS Units",
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "Resimac will fund these as an 'Equity Release' against the asset.\n\nMust be within 30 days of purchase\n\nResimac Require:\n\nCurrent Registration Papers\nProof of Purchase\nPictures of the asset (all sides, interior, ODO)\nAt settlement, they need a picture of the client in front of the car with something showing todays date",
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Resimac will consider someone as asset backed if the property is in their spouses name to eliminate the need for a deposit.\n\nHowever, the non property owner rate loading will still apply.',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary:
                'Resimac does not have a Startup Policy.\n\nBusiness must have been running for at least a year prior to application',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: "Resimac won't fund vehicles used for Rideshare or Taxi.",
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Warranties can be included if on dealer invoice.',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Credit Team',
          type: 'Broker Support',
          email: 'raf.credit@resimac.com.au',
          phone: '1300729955',
          position: null,
        },
        {
          name: 'Settlements Team',
          type: 'Broker Support',
          email: 'raf.settlements@resimac.com.au',
          phone: '1300729955',
          position: null,
        },
        {
          name: 'Sales Support',
          type: 'Broker Support',
          email: 'raf.salessupport@resimac.com.au',
          phone: '1300729955',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '1300729955',
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'Alex Zanfirache',
            type: 'Individual',
            email: 'alex@sonderaf.com.au',
            phone: '0448791974',
            position: 'BDM',
          },
          {
            name: 'Natalie Carey',
            type: 'Individual',
            email: 'Natalie.Carey@resimac.com.au',
            phone: '0461 400 780',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Ciaran Brady',
            type: 'Individual',
            email: 'ciaran.brady@resimac.com.au',
            phone: '0477 132 127',
            position: 'BDM',
          },
          {
            name: 'Ward Horsnell',
            type: 'Individual',
            email: 'ward@sonderef.com.au',
            phone: '0422570380',
            position: 'BDM - Sonder EF',
          },
          {
            name: 'Malcolm Kindred',
            type: 'Individual',
            email: 'Mal.Kindred@sonderef.com.au',
            phone: '0403068513',
            position: 'BDM - Sonder EF',
          },
        ],
        Victoria: [
          {
            name: 'Luke Fisher',
            type: 'Individual',
            email: 'luke.fisher@sonderef.com.au',
            phone: '0427 579 623',
            position: 'BDM - Sonder EF',
          },
          {
            name: 'Craig Platt',
            type: 'Individual',
            email: 'craig.platt@resimac.com.au',
            phone: '0439 683 491',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Justin McCue',
            type: 'Individual',
            email: 'justin.mccue@sonderef.com.au',
            phone: '0409 826 751',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Scotpac',
    logo: 'lender-logo-scotpac',
    categories: ['midprime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '156250281360',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Full Doc\nNo set minimum - contact BDM to discuss if under 2 years ABN and GST\n\nLow Doc\nMin 2 years ABN and GST',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Contact BDM',
              summary:
                'Full Doc\nNo set maximum age - case by case basis, contact BDM to discuss\n\nFast Doc\n20 years EOT - Primary Asset\nN/A Secondary Asset',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Primary\n\nAccess Equipment\nAgricultural Equipment\nBus\nCivil Construction\nConcrete Truck\nCrane\nForklift\nMotor Vehicles\nTrailer\nTrucks\nWoodworking Equipment\nForestry Equipment\n\n\nSecondary\nAutomotive Repair Equipment\nCommercial Cleaning Equipment\nCompressors\nConcrete Equipment\nConveyor\nCrusher\nDrill Rig\nEngineering Equipment\nManufacturing Equipment\nGenerator\nIndustrial Kitchen Equipment\nMedical Plant\nMining Equipment\nPackaging\nRacking\nRefridgeration Freezers\nSwamill\nShipping Containers\nRecycling Equipment & MURF Plant\nCommercial Food Equipment\n\n\nIf item is not on the above list, please discuss with BDM',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Balloons available for NEW assets only.\n\nIn line with ATO guidance.\n\nOn request, can look to approve as an exception on year 21/22 assets.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Must be discharged and not on credit file',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Term Loan\n• Loan Amount under $200K: Standard 2% with option to add additional 1-2%\n• Loan amount over $200k: Standard 2%',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Scotpac',
              summary: 'Interested party to be listed as \n\n"Scotpac"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'No set policy, will ask questions if something looks out of the ordinary.',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Doc\nNot set, contact BDM for low credit scores to discuss\n\nLow Doc - Primary Asset\nProperty Owner: Min 550\nNon-property Owner: Min 622 (10% deposit required if under 750)\n\nLow Doc - Secondary Asset\nProperty Owner: Min 600\r\nNon-property Owner: Min 622 (10% deposit required if under 750)',
            },
            unsecured: {
              label: 'Expand to See More',
              summary: '• Loan Amount <$200,000: Ideal 625 score\n\n• Loan Amount >$200k: Minimum 625',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Veda 1.1',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Must be paid\n\nRest of profile must mitigate defaults\n\nDiscuss with BDM before submission',
            },
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Full Doc\nNot generally needed for a Full Doc application\n\nLow Doc\nIf non-property owner, and credit score is between 622 and 750 - then 10% depsoit is needed.',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: '• 2 years Profit/Loss\n• Current Commitment Schedule\n• ATO portal\n• A&L for all directors',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documents required',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Interest discount can be given if paying out early, discuss BDM at time for more clarity.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund exotic cars",
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: '• Loan Amount <$200,000: 6 months Bank Statements\n\n• Loan Amount >$200k: Full Financials',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Scotpac will fund imported assets',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors AND Benficial owners to guarantee',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Up to $1 million\n\nFast Doc\nPrimary Asset - $150,000\nSecondary Asset - $75,000',
            },
            unsecured: {
              label: '$10,000 to $500,000',
              summary: '$10,000 to $500,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Term Loan\n• Loan Amount under $200K: 3% of loan amount\n• Loan amount over $200k: From 2% of loan amount',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Any Business Purpose Acceptable',
              summary: 'Any Business Purpose Acceptable',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Term Loan\n\n• Loan Amount < $50000: 6 - 12 months\n• Loan Amount between $50,000 and $200K: 6 - 24 months\n• Loan amount > $200k: 6 - 36 months',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '24 - 60 months',
              summary: null,
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Loan\nInvoice Funding\nTrade Finance\nLine of Credit\n\nPlease note: Only the Scotpac Business Term loan is detailed in Nodifi Knowledge',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No Doc',
              summary: 'No financial documents are required for the Scotpac',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Purchases\nCase by case, no set limit\n\nSale and Buyback\n100%\n\nAddtional collateral\n60%\n\n\nSubject to guidelines, we may ask for depositis for certain profiles.',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: '$96000 per annum',
              summary: '$96000 per annum, to qualify for minimum loan amount of $10,000',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Borrowers need to be an ABN holder',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly\nForntightly\nMonthly',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: null,
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '• Proof of Ownership\n• Proof of Invoice\n• Payout letter (or clear PPSR)\n• Vendor Bank Details',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: 'From 12%',
              summary: '• Loan Amount under $200K: From 16%\n\n• Loan amount over $200k: From 12%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Simple Interest',
              summary: 'Annual Simple Interest',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Scotpac will fund mid-term refinances',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Yes - if asset is insurable.',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Sectors\nCase by case basis\n\nAssets\nWont fnd anything that floats or flies',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Pruchased in the last 3 months\n\nDocs needed:\n• Original invoice\n• Current Rego\n• Valuation\n• Clear PPSR or Payout letters',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Term Loan\n\n• Loan Amount < $100000: No\n• Loan Amount between $1000,000 and $200K: Sometimes\n• Loan amount > $200k: Yes',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Business Term Loan\n\n• Loan Amount < $100000: 125% of monthly sales\n• Loan Amount > $100,000: 150% of monthly sales',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Low Doc \nNo\n\n\r\nFull Doc \nConsidered',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Case by case, call BDM to discuss.',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: 'Expand to sSee More',
              summary: '• Loan Amounts < $200k: Minimum 12 months\n\n• Loan Amounts > $200k: Minimum 36 months',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'Must be a PR or Citizen',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Asset Finance Applications',
          type: 'Broker Support',
          email: 'afapps@scotpac.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Asset Finance Documents',
          type: 'Broker Support',
          email: 'afdocs@scotpac.com.au',
          phone: null,
          position: null,
        },
        {
          name: 'Asset Finance Settlements',
          type: 'Broker Support',
          email: 'afsettlements@scotpac.com.au',
          phone: null,
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '1300207166',
          position: null,
        },
      ],
      Individual: {
        Queensland: [
          {
            name: 'Dayan Abeyegunawardene',
            type: 'Individual',
            email: 'abeyegunawardened@scotpac.com.au',
            phone: '0431704712',
            position: 'BDM - Business Funding',
          },
          {
            name: 'Dayan Abeyegunawardene',
            type: 'Individual',
            email: 'abeyegunawardened@scotpac.com.au',
            phone: '0431704712',
            position: 'BDM - Business Funding',
          },
          {
            name: 'Victoria Eagles',
            type: 'Individual',
            email: 'eaglesv@scotpac.com.au',
            phone: '0468597386',
            position: 'BDM - Asset',
          },
        ],
        'New South Wales': [
          {
            name: 'Erin Bleasdale',
            type: 'Individual',
            email: 'bleasdalee@scotpac.com.au',
            phone: '0451521841',
            position: 'BDM - Asset',
          },
          {
            name: 'Jerome Boadu',
            type: 'Individual',
            email: 'boaduj@scotpac.com.au',
            phone: '0420 365 215',
            position: 'BDM',
          },
          {
            name: 'Xavier Rego',
            type: 'Individual',
            email: 'regox@scotpac.com.au',
            phone: '407000642',
            position: 'BDM - Business Funding',
          },
        ],
        'South Australia': [
          {
            name: "Wayne O'Brien",
            type: 'Individual',
            email: 'obrienw@scotpac.com.au',
            phone: '0419744954',
            position: 'BDM - Asset Finance',
          },
          {
            name: 'Mark Munchenberg',
            type: 'Individual',
            email: 'munchenbergm@scotpac.com.au',
            phone: '0434318246',
            position: 'BDM - Business Funding',
          },
        ],
        'Western Australia': [
          {
            name: "Wayne O'Brien",
            type: 'Individual',
            email: 'obrienw@scotpac.com.au',
            phone: '0419744954',
            position: 'BDM - Asset Finance',
          },
          {
            name: 'Dean Bennett',
            type: 'Individual',
            email: 'bennettd@scotpac.com.au',
            phone: '0412983180',
            position: 'BDM - Business Funding',
          },
          {
            name: 'Mark Munchenberg',
            type: 'Individual',
            email: 'munchenbergm@scotpac.com.au',
            phone: '0434318246',
            position: 'BDM - Business Funding',
          },
        ],
        Victoria: [
          {
            name: 'Rhys Kinowski',
            type: 'Individual',
            email: 'kinowskir@scotpac.com.au',
            phone: '0413366788',
            position: 'BDM - Business Funding',
          },
          {
            name: 'Danny Luu',
            type: 'Individual',
            email: 'luud@scotpac.com.au',
            phone: '0418545240',
            position: 'BDM - Business Funding',
          },
          {
            name: 'Phil Freeman',
            type: 'Individual',
            email: 'freemanp@scotpac.com.au',
            phone: '0403097210',
            position: 'BDM - Asset',
          },
          {
            name: 'Peter Ryan',
            type: 'Individual',
            email: 'ryanpe@scotpac.com.au',
            phone: '0447488436',
            position: 'BDM - Asset',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'SHIFT',
    logo: 'lender-logo-shift',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '120265040380',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'ABN & GST',
              summary: '2 years ABN & GST',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'No Age Limit',
              summary: 'No Age Limit on any assets',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                "Primary Assets\nCars\nLight Commercial\nTrucks \nTrailers\nYellow Goods\nMaterial Handling\nAccess Equipment\n\nSecondary Equipment\nPrime Movers\nManufacturing Equipment\nMedical Equipment\nPrime Movers Long Haul\nCommercial Cleaning\nMachinery Attachments\n\n\nThe below assets are funded under the Shift 'Equipment Line' product which is a revolving limit, and has higher rates then their asset finance product. The same qualifying criteria and limits apply.\n\nTertiary Assets\nCatering & Hospitality Equipment\nSolar, IT Equipment & Telephony Equipment\nGym Equipment\nPOS Systems\nAV Equipment\nAged Assets\nAny other Asset\n\nFitout Finance\nProfessional Services fitouts - Medical, Accountant, Financial Planner and other services\nRetail fitouts - Cafes, Restaurants, Shops\nIndustrial - Factories, Scaffolding, Offices\nAny other Fitout Requirements",
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Annual Turnover $250k - $1.5M\nConsidered up to 30% (Primary Assets only)\n\nAnnual Turnover greater than $1.5M\n30% (Primary Assets Only - up to 60 month terms',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            unsecured: {
              label: 'Not Considered',
              summary: 'Not Considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Will fall under Tertiary Equipment',
            },
          },
        },
        'broker-origination-fee': {
          'applicant-type': 'Commercial',
          name: 'Broker Origination Fee',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'Nil',
            },
          },
        },
        brokerage: {
          'applicant-type': 'Commercial',
          name: 'Brokerage',
          data: {
            unsecured: {
              label: '2% - 4%',
              summary:
                'Term Loan: Up to 4% (inc GST) of the loan amount as an establishment fee (added to loan amount)\n\nBusiness Overdraft (paid at 1st drawdown): \nTurnover between $250k-$1.5M: 3% (Inc GST)\nTurnover above $1.5M: 2% (inc GST)',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Shift Financial Pty Ltd',
              summary: 'Interested Party to be listed as:\n\n"Shift Financial Pty Ltd"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund classic vehicles",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No limit',
              summary:
                'No firm policy information on credit enquiry limits.\n\nContact BDM to discuss if there are concerns',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 550',
              summary: 'Needs to be minimum 550+ Veda 1.1 Score',
            },
            unsecured: {
              label: '550',
              summary: '550 minimum guarantor score on both facility types',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Veda 1.1',
              summary: 'Shift use Veda 1.1 score',
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'No',
              summary:
                'Clean credit history\nNo dishonour payments or overdrawn bank accounts on bank statements\nNo existing loans with cash flow lenders',
            },
            unsecured: {
              label: 'Case by Case',
              summary:
                'Case by case\nDefault would need to be paid, call BDM to discuss prior to submission\n\nDefaults inside the last 3 months is a auto-knockout',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'No',
              summary: 'No firm policy information, contact BDM to discuss applicants circumstaces',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                '6 months bank statements (all business-related accounts)\nCopy of trust deed (if applicable)\nUp-to-date financial statements (including aged AP & AR)\nCopy of ATO Portal',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: '6 Months Statements',
              summary:
                'Shift require 6 months business bank statements, showing a minimum annual turnover of $250,000 to qualify for their Low Doc Product.\n\nShift will request ATO portals if:\n- No payments to ATO are evident on bank statements\n- A regular payment plan to ATO is evident on bank statements',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'No set policy for early payout fees.\nContact BDM to discuss.',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'excluded-industries': {
          'applicant-type': 'Commercial',
          name: 'Excluded industries',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Property development\nMining  Exploration/Services\nPrimary Agriculture(farming)\nBuilding & Construction (only on full doc basis)',
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'No',
              summary: "Won't fund exotic vehicles",
            },
          },
        },
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: 'Financial Documents Required',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Applications under $500,000\n6 months bank statements via live link\n\n\nApplications Over $500,000\n6 months bank statements via live link\nUp-to-date financial statements (including ages AP & AR)\nCopy of ATO portal',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Contact BDM',
              summary: 'No set policy for Grey Imports.\nContact BDM to discuss.',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors unless credit are comfortable to waive them on exception basis',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $1,000\nMax: $2,000,000',
              summary:
                'Minimum and Maximum lend amounts are based on application type\n\nLow Doc (Property Owner):\n$1,000 - $500,000\n\nFull Doc (Property Owner):\n $1,000 - $2,000,000\nMaximum Single asset capped at $1M\n\nNon-Property Owners\nCapped at $200,000 for Primary Assets, and $100,000 for Secondary Assets',
            },
            unsecured: {
              label: 'Up to $1,000,000',
              summary:
                'Accross both Facility types:\nTurnover $250k-$10M: Up to $500,000\nTurnover over $10M: Up to $1,000,000',
            },
          },
        },
        'lender-fee': {
          'applicant-type': 'Commercial',
          name: 'Lender Fee',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Term Loan: \nNil upfront\n$3.85 Direct Debit Fee\n\nBusiness Overdraft:\n$495 Annual fee for limits up to $100k\n$795 Annual Fee for limits over $100k',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Commercial',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Typical Loan Uses (but not limited to):\n\nWorking Capital loan \nHire staff\nATO debt\nPay invoices\nMarketing campaigns/initiatives\n                                                                              Term loan\nRefinance business debt (including ATO, max 3 years)\nDeposits for capital purchases\nBuying out directors/investors\nEquipment financing\nOpening new site/store\nExpansion\nUpgrading software and technology\nRefresh and refurnish premises',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan term',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Term Loan: Up to 5 years\n\nBusiness Overdraft: no set term / Revolving (repayments calc on a 4 year term)',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Turnover > $1.5M\nUp to 84 months\n\nTurnover < $1.5M\nUp to 60 months',
            },
          },
        },
        'loan-types': {
          'applicant-type': 'Commercial',
          name: 'Loan Types',
          data: {
            unsecured: {
              label: 'Expand to see More',
              summary: '• Business Overdraft\n• Business  Loan',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'Low-Doc',
              summary:
                'Shift offer a Low-Doc policy, meaning some financial documents are required for approval.\n\n6 months business bank statements will be needed for applications with exposure up to $500,000.\n\nPlease consult the Shift Prodcut guide for more information. A link to this can be found in the Shift Lender Resources folder.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary: '120% of Fair Market Value',
            },
          },
        },
        'minimum-turnover': {
          'applicant-type': 'Commercial',
          name: 'Minimum Turnover',
          data: {
            unsecured: {
              label: '$250,000',
              summary: '$250,000 for all facility types',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted, only on their "Equipment Line\' product',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'No',
              summary: 'Shift only provide funding to ABN holders',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Commercial',
          name: 'payment frequency',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Term Loan\nWeekly\n\nBusiness Overdraft\nWeekly, or Monthly available if annual turnover >$1.5 million)',
            },
          },
        },
        'payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Payout Fees',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Payouts are calculated as full actuarial',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Shift will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'Shift Require:\n\nVendors license\nInvoice \nRegistration papers\n Redbook Inspection\nProof of Bank account where funds will be transferred to\nPayout letter (if applicable)',
            },
          },
        },
        'rate-range': {
          'applicant-type': 'Commercial',
          name: 'Rate range',
          data: {
            unsecured: {
              label: '13.95% - 22.95%',
              summary:
                'Accross both Facility Types:\nTurnover < $1.5M: 22.95%\nTurnover between $1.5M-$5M: 20.95%\nTurnover between $5M-$10M: 17.95%\nTurnover > $10M: 13.95%',
            },
          },
        },
        'rate-type': {
          'applicant-type': 'Commercial',
          name: 'Rate Type',
          data: {
            unsecured: {
              label: 'Annual Percentage Rate',
              summary: 'Annual Percentage Rate',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Balloon Refinances Only',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'No Accepted',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Property Development\nMining/Exploration Services\nPrimary Agriculture (Farms)',
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Sale and buy back allowed up to 90 days from purchase',
            },
          },
        },
        security: {
          'applicant-type': 'Commercial',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Term Loan\nDirectors Guarantee\nProperty/asset security vary by industry and profile strength\nRegistration of ALLPAAP/GSA/Caveat for aggregate loan amounts over $300k\n\nBusiness Overdraft\nDirectors Guarantee\nProperty/asset security vary by industry and profile strength\nRegistration of  ALLPAAP/GSA/Caveat for aggregate loan amounts over $300k',
            },
          },
        },
        'servicing-measure': {
          'applicant-type': 'Commercial',
          name: 'Servicing Measure',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'There is no hard and fast rule, but some things to take into consideration are:\n\nThe two main ones are sales and liquidity. The general rule of thumb is that the limits are generally 1:1 of monthly average sales and a minimum average running bank balance of 10%-20% of the monthly average sales.\n\nIf liquidity is higher than 30% - higher ratio can be considered',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Property ownership includes properties owned by spouses and trusts',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'No',
              summary: 'Business must have a registered ABN for at least 2 years prior to application',
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        'time-in-business': {
          'applicant-type': 'Commercial',
          name: 'Time in Business',
          data: {
            unsecured: {
              label: '2 years',
              summary: '2 years for both facility types',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'No',
              summary: 'PR or Citizen only',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: "Warranties can't be included",
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Enquiries',
          type: 'Broker Support',
          email: 'partners@shift.com.au',
          phone: '1300972654',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'contact@shift.com.au',
          phone: '1300249649',
          position: null,
        },
      ],
      Individual: {
        'Western Australia': [
          {
            name: 'Geraldine Brabazon',
            type: 'Individual',
            email: 'geraldine.brabazon@shift.com.au',
            phone: '0412 946 050',
            position: 'BDM',
          },
          {
            name: 'Anna Scotter',
            type: 'Individual',
            email: 'anna.scotter@shift.com.au',
            phone: '0401 917 516',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Mike McCarthy',
            type: 'Individual',
            email: 'michael.mccarthy@shift.com.au',
            phone: '0414410903',
            position: 'BDM',
          },
          {
            name: 'Katherine Valderrama',
            type: 'Individual',
            email: 'katherine.valderrama@shift.com.au',
            phone: '02 7201 9934',
            position: 'BDM',
          },
          {
            name: 'Karan Sharma',
            type: 'Individual',
            email: 'karan.sharma@shift.com.au',
            phone: '0478 788 784',
            position: 'BDM',
          },
          {
            name: 'Vasa Eleninovski',
            type: 'Individual',
            email: 'vasa.eleninovski@shift.com.au',
            phone: '0413 454 125',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Mike McCarthy',
            type: 'Individual',
            email: 'michael.mccarthy@shift.com.au',
            phone: '0414410903',
            position: 'BDM',
          },
          {
            name: 'Katherine Valderrama',
            type: 'Individual',
            email: 'katherine.valderrama@shift.com.au',
            phone: '02 7201 9934',
            position: 'BDM',
          },
          {
            name: 'Karan Sharma',
            type: 'Individual',
            email: 'karan.sharma@shift.com.au',
            phone: '0478 788 784',
            position: 'BDM',
          },
          {
            name: 'Vasa Eleninovski',
            type: 'Individual',
            email: 'vasa.eleninovski@shift.com.au',
            phone: '0413 454 125',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Emilija Grubisic',
            type: 'Individual',
            email: 'emilija.grubisic@shift.com.au',
            phone: '0488 844 033',
            position: 'BDM',
          },
          {
            name: 'Simon Winters',
            type: 'Individual',
            email: 'simon.winters@shift.com.au',
            phone: '0473 061 282',
            position: 'BDM',
          },
          {
            name: 'Jaime-Lee Antonelli',
            type: 'Individual',
            email: 'jaimelee.antonelli@shift.com.au',
            phone: '0402 900 175',
            position: 'BDM',
          },
          {
            name: 'Bradley Richter',
            type: 'Individual',
            email: 'bradley.richter@shift.com.au',
            phone: '0478 000 696',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Darren Gibson',
            type: 'Individual',
            email: 'darren.gibson@shift.com.au',
            phone: '0414 373 907',
            position: 'BDM',
          },
          {
            name: 'Alejandro Pericas',
            type: 'Individual',
            email: 'alejandro.pericas@shift.com.au',
            phone: '03 9120 8609',
            position: 'BDM',
          },
          {
            name: 'Lee Davis',
            type: 'Individual',
            email: 'lee.davis@shift.com.au',
            phone: '0402 608 664',
            position: 'BDM',
          },
          {
            name: 'Steve Camilleri',
            type: 'Individual',
            email: 'steven.camilleri@shift.com.au',
            phone: '0493 108 368',
            position: 'BDM',
          },
          {
            name: 'Frank Palamara',
            type: 'Individual',
            email: 'frank.palamara@shift.com.au',
            phone: '0481 992 508',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Darren Gibson',
            type: 'Individual',
            email: 'darren.gibson@shift.com.au',
            phone: '0414 373 907',
            position: 'BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Simon Winters',
            type: 'Individual',
            email: 'simon.winters@shift.com.au',
            phone: '0473 061 282',
            position: 'BDM',
          },
          {
            name: 'Jaime-Lee Antonelli',
            type: 'Individual',
            email: 'jaimelee.antonelli@shift.com.au',
            phone: '0402 900 175',
            position: 'BDM',
          },
          {
            name: 'Bradley Richter',
            type: 'Individual',
            email: 'bradley.richter@shift.com.au',
            phone: '0478 000 696',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Lee Davis',
            type: 'Individual',
            email: 'lee.davis@shift.com.au',
            phone: '0402 608 664',
            position: 'BDM',
          },
          {
            name: 'Steve Camilleri',
            type: 'Individual',
            email: 'steven.camilleri@shift.com.au',
            phone: '0493 108 368',
            position: 'BDM',
          },
          {
            name: 'Frank Palamara',
            type: 'Individual',
            email: 'frank.palamara@shift.com.au',
            phone: '0481 992 508',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'Society One',
    logo: 'lender-logo-societyone',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Unsecured'],
    'box-folder-id': '153725669110',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            unsecured: {
              label: 'Min 18 years',
              summary: 'Minimum 18 years old',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                '•  Court actions, or bankruptcy recorded\r\n• Unpaid defaults or judgements over $500\r\n• More than two paid financial defaults for a maximum value of $2,000 in the last 3 years\r\n• Must not have been declined by SocietyOne or MONEYME in the past 30 days\r\n• The following RHI status will lead to a decline -RHI 2+ in last 4 months, RHI 3+ in last 7 months\r\n• More than 8 dishonoured payments in the last 90 days\r\n• Credit enquiries must be less than 5 in the last 7 days\r\n• Credit enquiries must be less than 8 in the last 30 days\n\nIf customer has another MONEYME product, minimum 6mths of repayments',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: '< 9 Dishonours',
              summary:
                '90 days illion bank statements required on every application \nIdeally no more than 3 non-financial dishonours in last 90 days \nWill accept less than 9 dishonours in the last 90 days',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: "No current bankrupts or Part IX's",
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            unsecured: {
              label: 'Expand to See Below',
              summary: '• Must be less than 5 in the last 7 days\r\n• Must be less than 8 in the last 30 days',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'Minimum 550',
              summary:
                'Minimum score of 550 is required \n\nMinimum score of 850 if casually employed\n\nCredit file must be atleast 6mths old to qualify',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'Up to 40%',
              summary:
                'Measured by the amount of Unsecured debt repayments as a percentage of the monthly gross income.\n\nUp to 40% is acceptable \n40-60% range can be considered if customer has strong profile \nOver 60% is a knockout',
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            unsecured: {
              label: 'Paid Only',
              summary: 'No unpaid default or judgements over $500',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'No early payout fees',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Minimum 3mths Employed',
              summary:
                'Minimum employment length requirements:\n\nFull time - Minimum 3 Months\nPart time - Minimum 3 Months\nCasual - Minimum 12 Months\nSelf-Employed - Minimum 3 Months \nIf client is self-employed and the ABN is less than 12 months old the maximum loan amount is $20,000\nMinimum Equifax score required for casually employed applicants is 850\n\nPolicy is not firm on minimum requirements, Contact BDM to workshop if required',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                "Applicant needs to have an active credit file (even if it's just a telco account)\nMin 6mth old credit file required",
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'No',
              summary:
                'Joint Applications are not accepted\n\nCan use x2 partner payslips to offset household expenses',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 - $70,000',
              summary:
                'Loan amounts between $5,000 - $50,000 are acceptable\n\nIf loan is secured will consider amounts up to $70,000',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Society One will fund for the following purposes:\n\n Medical Expenses\nHoliday\nVehicle Purchase\n Home Improvements\nDebt Consolidation\nCredit Card\nWedding\n Education\nTrailer\n Marine\n      Gap Finance     \nATO Debts',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            unsecured: {
              label: '24-84 Months',
              summary:
                'Only 24, 36, 60 month loan periods are acceptable\n\n84 Months will be considered if the loan is secured against an asset',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Allows applicants with 1 existing payday loan \n\n1 current payday loan is acceptable. If taken out within last 30 days, explanation around the reason for loan is required\n\nIf any more than one, and the rest of the profile fits, call BDM to workshop.',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            unsecured: {
              label: 'F/M',
              summary: 'Fortnightly & Monthly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary: 'Fortnightly & Monthly \r\n\r\nFortnightly - Divide monthly payment by 2.165',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                "Checked on every application \n\nAnything '4' or above is an instant decline \n\n1's, 2's and 3's will quote if rest of profile fits:\n\n 1's - there must be a '0' the following month to show that they are up to date. Otherwise, proof required.\n\n2's - Require 2 consecutive months of 0's to show the customer is up to date and making repayments on time again\n\n 3's - Require approx 6mths of 0's afterwards to show customer is back up to date (shorter on time history can be considered - call BDM to workshop)",
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Assets can be used as security for the loan\n\nAsset value must be atleast $5k per Glasses Guide\n\nCertificate of Insurance to be provided noting "SocietyOne Australia Pty Ltd" as the interested party',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer\nOvernight Transfer\n\nBefore Loan Documents:\n90 days bank statements (via illion) \n\nClient is sent a "loan offer" that they must accept before they are approved/declined - the loan offer is not an approval\n\nCompleted digital ID verification - sent by Society One\n\nCertificate of Currency noting "Society One Pty Ltd" as the interested party, if secured\n\nRequired For Settlement:\nAll documents signed and returned electronically\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: null,
              summary:
                'Accept Uber income \nWill use 3mths bank statements showing total credits, will take 60% of total credits, less tax, medicare levvy and GST',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Privacy Consent\nSigned Privacy Consent & Credit Guide \nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\n\nIdentification\nDrivers Licence\n1 form of secondary ID from:\nMedicare card\nPassport \n\nProof of Income\nPAYG: 2x most recent and consecutive payslips & 90 days illion bank statements - illion link will be sent to client via SMS\nSelf Employed: Last 90 days bank statements  \nRental Income: Rental Ledger\nCentrelink: Most recent Centrelink Income Statement - Income must be evident on bank statements\n\n\nProof of Property Ownership\nMost recent rates Notice\nOR\nTitle Search\n\nNon-Borrowing Spouse:\nSelf declared - typically no evidence needed - lender may request x2 most recent payslips',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            unsecured: {
              label: 'No',
              summary:
                'Must be Australian or NZ Citizen or Permanent Resident \n\n• Permanent resident and file <7 years - Passport or Medicare\r\nrequired\r\n• New Zealand citizen and file <7 years - Medicare required',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 's1-brokersupport@moneyme.com.au',
          phone: '0275011110',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'customer.service@societyone.com.au',
          phone: '1300395833',
          position: null,
        },
      ],
      Individual: {
        Victoria: [
          {
            name: 'Melissa Romeo',
            type: 'Individual',
            email: 'melissa.romeo@moneyme.com.au',
            phone: '0460 007 177',
            position: 'National Broker manager',
          },
        ],
        Tasmania: [
          {
            name: 'Melissa Romeo',
            type: 'Individual',
            email: 'melissa.romeo@moneyme.com.au',
            phone: '0460 007 177',
            position: 'National Broker manager',
          },
        ],
        'South Australia': [
          {
            name: 'Melissa Romeo',
            type: 'Individual',
            email: 'melissa.romeo@moneyme.com.au',
            phone: '0460 007 177',
            position: 'National Broker manager',
          },
        ],
        'Northern Territory': [
          {
            name: 'Melissa Romeo',
            type: 'Individual',
            email: 'melissa.romeo@moneyme.com.au',
            phone: '0460 007 177',
            position: 'National Broker manager',
          },
        ],
        Queensland: [
          {
            name: 'David Lightfoot',
            type: 'Individual',
            email: 'david.lightfoot@moneyme.com.au',
            phone: '0410 481 431',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'David Lightfoot',
            type: 'Individual',
            email: 'david.lightfoot@moneyme.com.au',
            phone: '0410 481 431',
            position: 'BDM',
          },
        ],
        'New South Wales': [
          {
            name: 'Moh Thavaratnam',
            type: 'Individual',
            email: 'moh.thava@moneyme.com.au',
            phone: '0411745849',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'WESTPAC',
    logo: 'lender-logo-westpac',
    categories: ['prime', 'classification', 'industry'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Facility', 'Secured'],
    'box-folder-id': '149797209397',
    facets: {
      commercial: {
        'abn-gst-registration': {
          'applicant-type': 'Commercial',
          name: 'ABN / GST Registration',
          data: {
            secured: {
              label: 'See More',
              summary:
                "Low Doc Applications\nABN 2 years and GST Registered 1 Day + for LOW DOC - Please consult the Westpac Matrix Guide PDF in the Westpac Lender Resources folder for more information.\n\nFull Doc Applications\nGenerally, minimum 2 years ABN. However, there may be some exceptions to this depending on the applicant.\n\nIf applicant's ABN is Under 2 years old, may considered if there is business or industry continuity, or other sources of income.\nContact BDM to workshop any concerns",
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Commercial',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Motor Vehicles:\nMaximum 12 years old at End of Term\n\nAll other accepted assets:\nMaximum 12 years old at end of Term',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Commercial',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Primary (New and Used) \nCars\nTrucks\nTrailers\nTractors\nAgricultural\nMedical Equipment\nEarth moving equipment \nIndustrial Plant equipment \nMaterial handling equipment\n\nSecondary (New Only)\nGolf Carts\nPrinting Press\nImaging Equipment\nWood working plant\nTherapy Equipment\nEngineering Machines\nLaboratory Equipment\n Compressors and Generators\nDiagnostic Equipment - Motor vehicle\nGPS Units - Must be funded with primary unit - EG Excavator\nAttachments for Material handling equipment - must be funded with primary unit\n\nTertiary (New Only) - Max 48mth term \nSolar Panels and Energy Efficient Assets\nButchers Plant\nSurveying Equipment\nMultifunction Devices, printers, photocopiers\nComputer Hardware - software limited to 30% of package\n\nUndesirable Tertiary Assets (may be considered with financials, based on strength of application)\nAttachments\nAir-conditioning units\nAircraft that are not involved in core business\nFitouts that are not movable fixtures\nArtworks and Antiques\nAmusement Machines\nAudio Visual\nComputer software\nCool Rooms\nContinuous and long wall mining systems\nKitchen Equipment\nMarine Vessels that are not involved in the core business operations\nHandheld GPS units/Mobile Phones\nHouse Boats\nPhotographic Equipment including minilabs\nSewing Machines / Embroidery Machines\nVending Machines\n\n Some other assets not shown here, may be considered, consult with BDM prior to submission',
            },
          },
        },
        balloon: {
          'applicant-type': 'Commercial',
          name: 'Balloon',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Based on the ATO Guidelines. Please use the below table as a GUIDE only. \n\nAs always, with all balloons, especially on used assets, will be at the credit assessors discretion, based on the Asset/LVR, and application strength.\n\nMotor Vehicle aged up to 12 years End of Term\n12 months = 65%\n24 months = 60%\n36 months = 50%\n48 months = 40%\n60 months = 30%\n\nLight Commercial aged up to 8 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\nHeavy Commercial aged up to 8 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\nTrailers (over 4.5T) - aged up to 10 years End of Term\n12 months = 60%\n24 months = 55%\n36 months = 50%\n48 months = 45%\n60 months = 40%\n\n\n\n\nAssets not listed in this table, consult BDM.',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Commercial',
          name: 'Bankruptcy',
          data: {
            secured: {
              label: 'No Bankruptcy',
              summary: 'Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'beauty-equipment': {
          'applicant-type': 'Commercial',
          name: 'Beauty Equipment',
          data: {
            secured: {
              label: 'See More',
              summary: 'Refer to BDM - will be case by case\n\nGenerally medical professionals only',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Commercial',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Westpac',
              summary: 'Interested Party to be listed as:\n\n"Westpac"',
            },
          },
        },
        'classic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Classic Vehicles',
          data: {
            secured: {
              label: 'Coming Soon',
              summary: null,
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Commercial',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary:
                'Application is system scored at time of submission, no set maximum amount if credit enquiries, case by case basis',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Application is system scored at time of submission, no set minimum credit score',
            },
          },
        },
        'credit-score-type': {
          'applicant-type': 'Commercial',
          name: 'Credit Score Type',
          data: {
            secured: {
              label: 'Comprehensive',
              summary: null,
            },
          },
        },
        defaults: {
          'applicant-type': 'Commercial',
          name: 'Defaults',
          data: {
            secured: {
              label: 'See More',
              summary:
                'No financial defaults\n\nSmall paid telco or utilities with good explanation on strong profiles may be accepted. Best to workshop with BDM prior to submission',
            },
          },
        },
        deposit: {
          'applicant-type': 'Commercial',
          name: 'Deposit',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Will be case by case basis, generally not needed if strong overall profile.\n\nMay be requested if tertiary or non-desirable assets',
            },
          },
        },
        'documents-required-full-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - FULL DOC',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Dependant on Transaction Size\n\nUnder $150k\nMay be eligible for No-Doc - please check the Westpac Matix PDF located in the Westpac Lender Resources folder for more information.\n\nUnder $250k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\n\n\nBetween $250k - $500k\nLast 2 years accountant prepared financial statements\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\n\nBetween $500k - $1,000,000\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing\n\nBetween $1,000,000+\nLast 3 years accountant prepared financial statements\nInterim or management accounts if financial statements year end > 6 months old\nCurrent A/L statement - all directors\nCommitment Schedule\nCurrent Tax portal (Integrated Client Account)\nCash Flow Projections (with assumptions)\nCurrent Aged Debtor Listing\nCurrent Aged Creditor Listing',
            },
          },
        },
        'documents-required-low-doc': {
          'applicant-type': 'Commercial',
          name: 'Documents Required - Low Doc',
          data: {
            secured: {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No Doc application',
            },
          },
        },
        'early-payout-fees': {
          'applicant-type': 'Commercial',
          name: 'Early Payout Fees',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Early termination fee of $400. In addition, a break cost is applied, break explanation below and is also detailed  in General Terms within Loan Docs.\n\nHow are break costs calculated? \nOur break costs formula is complex. This is a simplified description.\nWe will incur a loss and you will have to pay break costs if, on the day a prepayment, the wholesale interest rate applicable for your remaining fixed rate term is less than the wholesale interest rate applicable when you began your fixed rate period. We refer to this as the ‘difference in wholesale interest rates’.\nTo calculate the amount of the break costs, we multiply the difference in wholesale interest rates with the remaining term in your fixed rate period and the average loan account balance that would have applied during that time if you had not made any prepayments. The amount is then converted to its value in today’s dollars.\nPlease contact BDM if you would like to see the formula used to calculate break costs. \n\n\nI have been provided with a break cost in the past and the amount has now changed – why is this the case? \nWholesale interest rates change daily, and the changes can be significant especially if wholesale interest rates continue to decrease. Break costs are valid for 7 calendar days from the day they are calculated.\n\nHow long is a break cost quote valid for?\nAs noted above, break cost quotes are valid for 7 calendar days from the day the break costs are calculated. If you decide to proceed with breaking your fixed loan, your request needs to be submitted and processed within the 7 calendar days for the quote to be honoured. For example, for a break cost calculated on Wednesday 23rd November, the request must be lodged and processed by close of business Tuesday 30th November.\n\nWhere can I find information on the Wholesale Interest Rates? \nThe wholesale interest rate is commercially sensitive and not displayed publicly. There is no way to predict what the wholesale interest rate will be and it changes frequently subject to market conditions. Movement in Westpac’s Variable or Fixed rates do not form part of the calculation we use to establish if a break cost is applicable.\n\nBe careful with break costs:\nBreak costs may be high - sometimes tens of thousands of dollars. Ask us for an estimate of the break costs and seek independent financial advice before you repay early or change your loan',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Commercial',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: null,
            },
          },
        },
        'exotic-vehicles': {
          'applicant-type': 'Commercial',
          name: 'Exotic Vehicles',
          data: {
            secured: {
              label: 'Case by Case',
              summary: 'For certain customers, confirm with BDM prior to submission',
            },
          },
        },
        'grey-imports': {
          'applicant-type': 'Commercial',
          name: 'Grey Imports',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Full Application only',
            },
          },
        },
        'how-many-directors-to-guarantee': {
          'applicant-type': 'Commercial',
          name: 'How many directors to guarantee?',
          data: {
            secured: {
              label: 'All',
              summary: 'All directors must provide guarantees',
            },
          },
        },
        'interest-only-repayments': {
          'applicant-type': 'Commercial',
          name: 'Interest Only Repayments',
          data: {
            facility: {
              label: 'Yes - up to 3 years',
              summary: null,
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Commercial',
          name: 'Lend Amounts',
          data: {
            secured: {
              label: 'Min: $0\nMax: No LIMIT',
              summary:
                'Low-Doc\nPlease see the Westpac Matrix PDF located in the Westpac Lender Resources folder for more information\n\nFull-Doc\nNo Maximum Lend amount for Full Doc Applications\n\nBased on strength of application and financials/servicing',
            },
          },
        },
        'loan-term': {
          'applicant-type': 'Commercial',
          name: 'Loan Term',
          data: {
            facility: {
              label: 'Up to 10 Years',
              summary: 'GSA Secured: 5 - 7 years\nProperty Secured: Up to 10 years',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Commercial',
          name: 'Loan Terms',
          data: {
            secured: {
              label: 'Min: 12 Months\nMax: 84 Months',
              summary: 'Minimum 12 Months \nMaximum 84 Months',
            },
          },
        },
        'low-doc-no-doc-or-self-dec': {
          'applicant-type': 'Commercial',
          name: 'Low Doc, No Doc, or Self Dec?',
          data: {
            secured: {
              label: 'No-Doc',
              summary:
                'Westpac offer a No Doc policy, meaning no financial documents or income figures are required for approval.\n\nPlease consult the Westpac Matrix PDF in the Westpac Lender Resources folder for more information.',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Commercial',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '120%',
              summary:
                'Policy is 120%, however, accessories can be no more than 10% of purchase price (factory or high level aftermarket options on new vehicles to maximum 10% of purchase price fitted at delivery). \n\nNo negative equity. \n\nDiscuss with BDM if outside these parameters',
            },
          },
        },
        'lvr-practice-goodwill': {
          'applicant-type': 'Commercial',
          name: 'LVR - Practice Goodwill',
          data: {
            facility: {
              label: 'EBITDAO or Recurring Revenue',
              summary: 'EBITDAO - Up to 2.5 - 3 times OR\n50% of Gross Fee Income\nLVR up to 70% of above valuation',
            },
          },
        },
        'multiple-assets-on-one-loan': {
          'applicant-type': 'Commercial',
          name: 'Multiple Assets on one loan?',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Multiple assets on one loan accepted',
            },
          },
        },
        'payg-chattel-mortgage': {
          'applicant-type': 'Commercial',
          name: 'PAYG Chattel Mortgage',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will need:\nLetter from employer confirming 50% business use\nCar Allowance in payslips\nLast 2 years Individual tax returns',
            },
          },
        },
        'prime-movers': {
          'applicant-type': 'Commercial',
          name: 'Prime Movers',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Westpac will fund Prime Movers',
            },
          },
        },
        'private-sale-requirements': {
          'applicant-type': 'Commercial',
          name: 'Private Sale Requirements',
          data: {
            secured: {
              label: 'See More',
              summary:
                'The following documents are required from the seller:\nLicence\nRegistration - if Registerable asset\nOriginal proof of purchase to confirm ownership - may be requested for non registarable assets.\nPrivate sale invoice\nProof of bank account where funds will be transferred to\nPayout letter (if asset under finance)\n\nInspection\nInspection can be carried out by an accredited broker, otherwise, Redbook inspection is acceptable',
            },
          },
        },
        'purpose-business-growth': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Cash Flow\nGrowth Funding\nTech Investment\nCaptial Expenditure',
            },
          },
        },
        'purpose-business-growth-capex': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Business Growth / Capex',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Equipment Finance',
            },
          },
        },
        'purpose-debt-consolidation-or-restructuring': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Debt Consolidation &/or Restructuring',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Director Loans',
            },
          },
        },
        'purpose-investment-equity-release': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Investment Equity Release',
          data: {
            facility: {
              label: 'Yes',
              summary: null,
            },
          },
        },
        'purpose-mergers-acquisition': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Mergers & Acquisition',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition\nPractice Merger\nRent Roll Acquisition',
            },
          },
        },
        'purpose-purchase-owner-occupied-property': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchase owner occupied property',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Purchase/convert owner occupied pharmacy premises',
            },
          },
        },
        'purpose-purchasing-existing-medical-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing existing Medical Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-purchasing-existing-pharmacy': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Purchasing Existing Pharmacy',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Business Acquisition',
            },
          },
        },
        'purpose-setting-up-new-practice': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Setting up New Practice',
          data: {
            facility: {
              label: 'Yes',
              summary: 'New Business Establishment',
            },
          },
        },
        'purpose-succession-planning': {
          'applicant-type': 'Commercial',
          name: 'PURPOSE - Succession Planning',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Employee Buy In\nPartner Exit\nShareholder Restructure',
            },
          },
        },
        refinance: {
          'applicant-type': 'Commercial',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Ballon Only',
              summary:
                'Balloon Refinances acceptable.\n\nMid-term refinances generally not accepted, unless suitable business case can be provided (ie director buy out or business purchase)',
            },
          },
        },
        'repairable-write-offs': {
          'applicant-type': 'Commercial',
          name: 'Repairable Write-Offs?',
          data: {
            secured: {
              label: 'No',
              summary: 'Repairable Write-Offs are not acceptable assets',
            },
          },
        },
        'restricted-sectorsassets': {
          'applicant-type': 'Commercial',
          name: 'Restricted Sectors/Assets',
          data: {
            secured: {
              label: null,
              summary: null,
            },
          },
        },
        'sale-and-buyback': {
          'applicant-type': 'Commercial',
          name: 'Sale and BuyBack',
          data: {
            secured: {
              label: 'Yes',
              summary:
                "MUST be within 30 days of Purchase\r\n\r\nWon't go outside of this  Policy, unless by a week or so.\r\n\r\nWHAT YOU NEED:\r\nProof of Payment\r\nInspection Completed (Broker can do, or Redbook)\r\nInvoice within 30 days\r\n\r\n**Full Documentation only",
            },
          },
        },
        'security-corporate-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Corporate Guarantees',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to group corporate structure',
            },
          },
        },
        'security-directors-personal-guarantees': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Directors Personal Guarantees',
          data: {
            facility: {
              label: 'Joint & Several',
              summary: null,
            },
          },
        },
        'security-fixed-charge-over-equipment': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Fixed Charge over Equipment',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-freehold-property-commercial': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Commercial',
          data: {
            facility: {
              label: 'LVR up to 70%',
              summary: null,
            },
          },
        },
        'security-freehold-property-residential': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Freehold Property Residential',
          data: {
            facility: {
              label: 'LVR up to 100%',
              summary: null,
            },
          },
        },
        'security-gsa': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - GSA',
          data: {
            facility: {
              label: 'Fixed & Floating Charge',
              summary: null,
            },
          },
        },
        'security-key-person-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Key Person Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'security-keyman-insurance': {
          'applicant-type': 'Commercial',
          name: 'SECURITY - Keyman Insurance',
          data: {
            facility: {
              label: 'Yes',
              summary: 'Subject to management structure and experience',
            },
          },
        },
        'spousal-asset-backing': {
          'applicant-type': 'Commercial',
          name: 'Spousal Asset Backing',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Need documentation to validate that they are MARRIED only. (No Defacto)',
            },
          },
        },
        'start-up-policy': {
          'applicant-type': 'Commercial',
          name: 'Start Up Policy',
          data: {
            secured: {
              label: 'Contact BDM',
              summary:
                "ABN's less than 2 years may be considered on a case by case basis - no set policy. Best to discuss with BDM prior to submission",
            },
          },
        },
        taxirideshare: {
          'applicant-type': 'Commercial',
          name: 'Taxi/Rideshare',
          data: {
            secured: {
              label: 'No',
              summary: 'Wont fund taxis or vehicles used for Rideshare',
            },
          },
        },
        visas: {
          'applicant-type': 'Commercial',
          name: "Visa's",
          data: {
            secured: {
              label: 'PR/Citizen Only',
              summary: 'No Temporary Visas',
            },
          },
        },
        warranties: {
          'applicant-type': 'Commercial',
          name: 'Warranties',
          data: {
            secured: {
              label: 'No',
              summary: 'Warranties are not able to be included',
            },
          },
        },
      },
      consumer: [],
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Deal Build (Not Xpress)',
          type: 'Broker Support',
          email: 'efodealbuild@westpac.com.au',
          phone: '1300360422 (Option 1)',
          position: null,
        },
        {
          name: 'Documentation Team',
          type: 'Broker Support',
          email: 'efosec@westpac.com.au',
          phone: '1300360422 (Option 2)',
          position: null,
        },
        {
          name: 'Deal Build (Xpress)',
          type: 'Broker Support',
          email: '3rdpartyexpressdealbuild@westpac.com.au',
          phone: '1300360422 (Option 1)',
          position: null,
        },
        {
          name: 'Settlement Workflow (Not Xpress)',
          type: 'Broker Support',
          email: 'wefsettlements@westpac.com.au',
          phone: '1300360422 (Option 3)',
          position: null,
        },
        {
          name: 'Settlement Workflow (Xpress)',
          type: 'Broker Support',
          email: 'drivexpress_Settlements@westpac.com.au',
          phone: '1300360422 (Option 3)',
          position: null,
        },
        {
          name: 'Broker Customer Service',
          type: 'Broker Support',
          email: 'businessfinanceopseng-nsw@westpac.com.au',
          phone: '1300360322',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: null,
          phone: '132142',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Craig Hannan',
            type: 'Individual',
            email: 'channon@westpac.com.au',
            phone: '0439018209',
            position: 'BDM',
          },
          {
            name: 'Farbs Abroon',
            type: 'Individual',
            email: 'farbs.abroon@westpac.com.au',
            phone: '0418673972',
            position: 'BDM',
          },
          {
            name: 'Steven Dilworth',
            type: 'Individual',
            email: 'sdilworth@westpac.com.au',
            phone: '0439 178 296',
            position: 'BDM - Equipment',
          },
        ],
        'Western Australia': [
          {
            name: 'Jenny Whelan',
            type: 'Individual',
            email: 'jwhelan@westpac.com.au',
            phone: '0478319960',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Sandy Harle',
            type: 'Individual',
            email: 'sharle@westpac.com.au',
            phone: '0418727017',
            position: 'BDM',
          },
          {
            name: 'Jeff Bloink',
            type: 'Individual',
            email: 'jbloink@westpac.com.au',
            phone: '0408005760',
            position: 'BDM',
          },
          {
            name: 'Alan Comer',
            type: 'Individual',
            email: 'alan.comer@westpac.com.au',
            phone: '0466358986',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'David Johns',
            type: 'Individual',
            email: 'djohns@westpac.com.au',
            phone: '0417528491',
            position: 'Equipment Finance Manager',
          },
        ],
        Victoria: [
          {
            name: 'Sanjeev Lal',
            type: 'Individual',
            email: 'sanjeev.lal@westpac.com.au',
            phone: '0418392185',
            position: 'BDM',
          },
          {
            name: 'Vicki Crowley',
            type: 'Individual',
            email: 'vcrowley@westpac.com.au',
            phone: '0419 333 778',
            position: 'BDM - Equipment',
          },
        ],
        'South Australia': [
          {
            name: 'Hayden Lever',
            type: 'Individual',
            email: 'hayden.lever@westpac.com.au',
            phone: '0418 828 249',
            position: 'BDM - Equipment',
          },
        ],
        'Northern Territory': [
          {
            name: 'Hayden Lever',
            type: 'Individual',
            email: 'hayden.lever@westpac.com.au',
            phone: '0418 828 249',
            position: 'BDM - Equipment',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Steven Dilworth',
            type: 'Individual',
            email: 'sdilworth@westpac.com.au',
            phone: '0439 178 296',
            position: 'BDM - Equipment',
          },
        ],
      },
    },
    tags: null,
  },
  {
    name: 'WISR',
    logo: 'lender-logo-wisr',
    categories: ['prime'],
    'applicant-types': ['Consumer'],
    'loan-types': ['Secured', 'Unsecured'],
    'box-folder-id': '156249619098',
    facets: {
      commercial: [],
      consumer: {
        'age-of-applicant': {
          'applicant-type': 'Consumer',
          name: 'Age of Applicant',
          data: {
            unsecured: {
              label: 'Min 18 years',
              summary:
                'Applicant must be at least 18 years old\n\nIf under 26years old, and earning less than $70k gross per annum, will be\ncapped at $25k',
            },
            secured: {
              label: 'Minimum 18+',
              summary:
                'Applicant must be atleast 18 years old\n\nIf under 26years old, and earning less than $70k gross per annum, will be capped at $35k secured lend',
            },
          },
        },
        'age-of-asset': {
          'applicant-type': 'Consumer',
          name: 'Age of Asset',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Wisr accepts vehicles up to 15 years 11 months old (from compliance date) at end of the loan term as security for secured vehicle loans\r\n\nVehicles > 5 years old not applicable for 7 year loan term\r\n\nVehicles with compliance dates up to ten (10) and twelve (12) years prior to the start of the loan will be eligible for five (5) year three (3) year loan terms respectively.\r\n\nPlease note: Wisr goes by Compliance date (not build date)',
            },
          },
        },
        'age-of-credit-file': {
          'applicant-type': 'Consumer',
          name: 'Age of Credit File',
          data: {
            secured: {
              label: 'No Minimum',
              summary: 'Wisr can assist with first time lends. No minimum credit file required',
            },
          },
        },
        'asset-types': {
          'applicant-type': 'Consumer',
          name: 'Asset Types',
          data: {
            secured: {
              label: 'Expand to See Full List',
              summary: 'Motor Vehicles\nCaravans\nCamper Trailers\nLight commercial',
            },
          },
        },
        'auto-knockouts': {
          'applicant-type': 'Consumer',
          name: 'Auto Knockouts',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                "Adverse Repayment history:\n* '4' or more or any 'X' in the last 24 months on any open or closed accounts\n* '2' or more as the most recent RHI for open accounts\n\nFinancial Hardship Indicators (A or V) for Loan Purposes excluding Debt\nConsolidation:\n* A or V within the last 3 months on any open or closed accounts\n* A or V within the last 12 months & RHI > 0 in last 3 months\n\nFinancial Hardship Indicators (A or V) for Loan Purposes for Debt\nConsolidation:\n* A or V AND RHI > 0 both within last 3 months on any open or closed\naccounts\n\nDebt Collection: Over $100 or ongoing debt with a debt collections agency\nor repair company within the last 3 months\n\nLarge gambling spending relative to income > 30% or > $5000 total in last\n3mths\n\nApplicant has payment dishonours under a SACC loan in last 3mths\n\nCentrelink recipients with Lump Sum Advance repayments where 45% or\nmore of income is from Centrelink benefits\n\nCustomers who live in a remote postcode and their income is only from\nGovernment Benefits\n\nAn Applicant who states they have no bank account\n\nWisr's Servicing Calculation shows Net Servicing Ratio (NSR) <1.01",
            },
          },
        },
        balloon: {
          'applicant-type': 'Consumer',
          name: 'Balloon',
          data: {
            secured: {
              label: 'No',
              summary: 'No Balloon payments available',
            },
          },
        },
        'bank-statement-requirements-and-conduct': {
          'applicant-type': 'Consumer',
          name: 'Bank Statement Requirements and Conduct',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Bank Statement conduct is reviewed for all applications \n\nBanking Conduct to be as follows: \n\nRegular salary credits \n• Must not have significant gambling transactions (30% of income or $5000+ total spend in 3mths) \n• Any debt management evident on banks will be questioned \n \nOne Score <640 - No more than 2 dishonours in 90 days \nOne Score =/>640 - No more than 5 dishonours in 90 days \n\nUndisclosed liabilities are not preferred, not an instant decline but they will ask for more details \n\nGeneral Living Expenses (GLE): Wisr apply the great of either (i) applicant\'s declared living expenses plus any relevant Buy Now, Pay Later (BNPL) and ATM withdrawals (see below for details of when these are added) OR (ii) HEM. \n\nAdditional Living Expenses (ALE): Recurring expenditure declared or identified from bakn statements that is not part of HEM or GLE may be added e.g., life insurance, private health insurance, private school fees or gambling. \n\nBNPL: 13 or more transactions or total spend =/> $500 within 90-day bank statements then monthly average spend added to declared General Living Expenses \n\nATM Withdrawals: \n• When an application has high ATM usage e.g. spend is =/> 30% of net income or =/> 5k in 90 days all ATM withdrawals are facoted into "other GLE" \n• In cases where ATM spend is not of high usage but frequent and recurring this spend will be compared to the total declared expenses and may be added to total GLE if the total declared expenses appear under disclosed compared with the total spend seen on the last 3 months statements * All ATM withdrawals , at licensed premises, ware factored into ALE regardless of the amount of spend. These transactions are treated like gambling.\n\n Accommodation expenses: \nFor single applicant loans: \n• For applicants < 26yo and Living with parents - $400 p/month \n• For applicants < 26yo and Boarding / Employer provides acommodation: $650 p/month * For applicants =/> 26yo and Boarding / Living with parents / Employer provides acommodation: $650 p/month \n\nFor joint loans: \n• If the primary applicant is Boarding, Living with parents / Employer provides accommodation: $750 p/month for applicant 1 and $0 for applicant 2 \n• Recent monthy P+I mortgage payment visible in bank statements will be multiplied by a buffer of 1.15. Where mortgage repayments are fixed, interest-only or not visible in bank statements Wisr will estimate a monthly payment based on the original loan amount borrowed and a Standard Variable Rate \n\nWill not proceed if customer does not have 90 days of Bank Statements Undisclosed liabilities are not preferred, not an instant decline but they will ask for more details\n\nSecured Loans\nBank statements are no longer required. \nEligibility is dependant upon the vehicles age, LVR, Servicing Capacity and Credit Score',
            },
          },
        },
        'bank-statements': {
          'applicant-type': 'Consumer',
          name: 'Bank Statements',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Bank Statement conduct is reviewed for all applications requiring bank statmeents\n\nBanking Conduct to be as follows:\n\nRegular salary credits\nMust not have significant gambling transactions (>30% of income or >$,5000 total spend in 3mths)\nAny debt management evident on banks will be questioned\n\nOne Score <640 - No more than 2 dishonours in 90 days\nOne Score =/>640 - No more than 5 dishonours in 90 days\n\nUndisclosed liabilities are not preferred, not an instant decline but they will ask for more details\n\nGeneral Living Expenses (GLE): Wisr apply the great of either (i) applicant\'s declared living expenses plus any relevant Buy Now, Pay Later (BNPL) and ATM withdrawals (see below for details of when these are added) OR (ii) HEM.\n\nAdditional Living Expenses (ALE): Recurring expenditure declared or identified from bakn statements that is not part of HEM or GLE may be added e.g., life insurance, private health insurance, private school fees or gambling.\n\nBNPL: 13 or more transactions or total spend =/> $500 within 90-day bank statements then monthly average spend added to declared General Living Expenses\n\nATM Withdrawals:\n* When an application has high ATM usage e.g. spend is =/> 30% of net income or =/> 5k in 90 days all ATM withdrawals are facoted into "other GLE"\n* In cases where ATM spend is not of high usage but frequent and recurring this spend will be compared to the total declared expenses and may be added to total GLE if the total declared expenses appear under disclosed compared with the total spend seen on the last 3 months statements\n* All ATM withdrawals , at licensed premises, ware factored into ALE regardless of the amount of spend. These transactions are treated like gambling.\n\nAccommodation expenses\nFor single applicant loans:\n* For applicants < 26yo and Living with parents - $400 p/month\n* For applicants < 26yo and Boarding / Employer provides acommodation: $650 p/month\n* For applicants =/> 26yo and Boarding / Living with parents / Employer provides acommodation: $650 p/month\n\n\nFor joint loans:\n* If the primary applicant is Boarding, Living with parents / Employer provides accommodation: $750 p/month for applicant 1 and $0 for applicant 2\n* Recent monthy P+I mortgage payment visible in bank statements will be multiplied by a buffer of 1.15. Where mortgage repayments are fixed, interest-only or not visible in bank statements, Wisr will estimate a monthly payment based on the original loan amount borrowed and a Standard Variable Rate\n\nNo Bank Statements available, with the following criteria:\n* Cars only (Private Sale or Dealer)\n* Equifax OneScore =/> 640 | Wisr Score =/> 730\n* Full Time, Part Time or Casual (if casual, must be =/> 9 months casual)\n* Owner, Buyer or Renter\n* vehicle age < 10 years (from compliance date) at end of loan term\n* LVR </= 130%\n* Net Servicing Ratio 1.1\n* Sole applicants only\n* No small amount credit (Payday), Salary Advance enquiries or open facilities in credit report\n*  <$80k inclusive of fees',
            },
          },
        },
        bankruptcy: {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy',
          data: {
            unsecured: {
              label: 'NO',
              summary: 'Current or Previously Bankrupt (including Part 9 Bankruptcy) Applicants are\r\nnot considered',
            },
          },
        },
        'bankruptcy-full-and-part-9': {
          'applicant-type': 'Consumer',
          name: 'Bankruptcy (Full and Part 9)',
          data: {
            secured: {
              label: 'No',
              summary: 'Current or Previously Bankrupt (including Part 9 Bankruptcy) Applicants are not considered',
            },
          },
        },
        'centrelink-only': {
          'applicant-type': 'Consumer',
          name: 'Centrelink Only',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Centrelink Only applicants may be considered\n\nAged Pension (including overseas pension) & VET Affairs Pension can be treated as Sole Source Income\r\n\nSingle applicants, or joint applicants who recieve Carers/DSP must now be in conjunction with PAYG or Self-employed income.\r\nIf the first applicant is PAYG or Self employed, then the joint applicant can be soley on centrelink or used to apportion income',
            },
          },
        },
        'certificate-of-currency': {
          'applicant-type': 'Consumer',
          name: 'Certificate of Currency',
          data: {
            secured: {
              label: 'Required',
              summary: 'Interested Party to be listed as:\n\n"Wisr Finance Pty Ltd"',
            },
          },
        },
        clawbacks: {
          'applicant-type': 'Consumer',
          name: 'Clawbacks',
          data: {
            secured: {
              label: 'Consult Commission Schedule',
              summary: 'Please consult the Commission Schedule in the Broker Resources folder for clawback information',
            },
          },
        },
        'court-actions': {
          'applicant-type': 'Consumer',
          name: 'Court Actions',
          data: {
            secured: {
              label: 'No',
              summary: 'Applicant must not have any court actions recorded on credit file',
            },
          },
        },
        'credit-enquiries': {
          'applicant-type': 'Consumer',
          name: 'Credit Enquiries',
          data: {
            secured: {
              label: 'No Limit',
              summary: 'Based on applicants credit scores',
            },
            unsecured: {
              label: 'Expand to See Below',
              summary:
                'Assessment is based on score, rather than number of enquiries. Contact BDM to workshop if required',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Consumer',
          name: 'Credit Score',
          data: {
            unsecured: {
              label: 'Expand to Ssee more',
              summary: 'Equifax One Score =/> 500\nWisr Score =/>500\nIllion comp. Score =/> 450',
            },
            secured: {
              label: 'Minimum 500',
              summary: 'Equifax One Score =/> 500 AND a Wisr Score =/> 480',
            },
          },
        },
        'debt-to-income-ratio': {
          'applicant-type': 'Consumer',
          name: 'Debt to Income Ratio',
          data: {
            unsecured: {
              label: 'Limited',
              summary:
                "Personal loan applicants under 26yo and earning under $70k gross per\r\nannum will be capped at $25k\n\nApplicants may be capped to limit their total monthly debt and\r\naccommodation expense as a percentage of their assessed, net after-tax\r\nmonthly income to 60%\n\r\nTotal non-mortgage debt limits, including eh proporsed Wisr loan, as a\r\npercentage of the applicant's total gross annual income cannot exceed 100%",
            },
          },
        },
        defaults: {
          'applicant-type': 'Consumer',
          name: 'Defaults',
          data: {
            secured: {
              label: 'Paid or unpaid defaults <$1,000 within last 3 years',
              summary: 'Can consider paid or unpaid defaults <$1,000 within last 3 years',
            },
            unsecured: {
              label: '< $1000',
              summary:
                'Can consider paid or unpaid defaults <$1,000 within last 3 years\n\nAny defaults will need to be paid prior to settlement',
            },
          },
        },
        'drivers-licence-requirement': {
          'applicant-type': 'Consumer',
          name: 'Drivers Licence Requirement',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Drivers licence required',
            },
          },
        },
        'early-termination-fees': {
          'applicant-type': 'Consumer',
          name: 'Early Termination Fees',
          data: {
            unsecured: {
              label: 'Nil',
              summary: 'No early payout fees',
            },
            secured: {
              label: 'Nil',
              summary: 'Wisr has no early termination fees',
            },
          },
        },
        'electric-vehicle-discount': {
          'applicant-type': 'Consumer',
          name: 'Electric Vehicle Discount',
          data: {
            secured: {
              label: 'No',
              summary: '0.5% discount for Electric Vehicles',
            },
          },
        },
        employment: {
          'applicant-type': 'Consumer',
          name: 'Employment',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Minimum employment length requirements:\r\n\nFull Time or Part time combined employment in previous and current roles =/> 6 months\r\nDay-1 in new job OK, Probation OK, Different Industry OK\r\n\nCasual/Contractor =/> 4 months and combined tenure in previous and current roles is =/> 6 months\r\nDifferent Industry OK\r\n\nSelf Employed/Sole Trader - Active ABN =/> 12 months\r\n\nWill accept the following pensions as sole source of income:\r\n* Vet Affairs\r\n* Age Pension including overseas pension',
            },
          },
        },
        'employment-requirements': {
          'applicant-type': 'Consumer',
          name: 'Employment Requirements',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Minimum employment length requirements:\n\nFull Time or Part time combined employment in previous and current roles\n=/> 6 months\nDay-1 in new job OK, Probation OK, Different Industry OK\n\nCasual/Contractor =/> 4 months and combined tenure in previous and\ncurrent roles is =/> 6 months\nDifferent Industry OK\n\nSelf Employed/Sole Trader - Active ABN =/> 12 months\n\nWill accept the following pensions as sole source of income:\n* Vet Affairs\n* Age Pension including overseas pension',
            },
          },
        },
        'first-time-lend': {
          'applicant-type': 'Consumer',
          name: 'First Time Lend',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Will provide first time lending\n\nWill accept brand new Bureau files for applicants =/> 18yo\r\nApplicants under 26yo earning less than $70kpa will be capped at $25k\r\nPersonal loan',
            },
          },
        },
        'first-time-lends': {
          'applicant-type': 'Consumer',
          name: 'First Time Lends',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Wisr will assist with first time lends\n\nIf under 26years old, and earning less than $70k gross per annum, will be capped at $35k secured lend',
            },
          },
        },
        'joint-applications': {
          'applicant-type': 'Consumer',
          name: 'Joint Applications',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Joint Applications are accepted\n\n Loan terms must be equally beneficial to both parties. \nWill take the higher of the 2 applicants scores',
            },
          },
        },
        'lend-amounts': {
          'applicant-type': 'Consumer',
          name: 'Lend Amounts',
          data: {
            unsecured: {
              label: '$5,000 - $65,000 (inc fees)',
              summary:
                'Loan amounts between $5,000 - $65,000 (inc fees) are acceptable\n\nMaximum exposure of two loans allowed to a total of $100k\nMust be different loan purpose for each loan (but can be same where both\nloans are joint applicants)\n\nPersonal loan applicants under 26yo and earning under $70k gross per\nannum will be capped at $25k',
            },
            secured: {
              label:
                '$10,000 - $100,000\n\nIf under 26years old, and earning less than $70k gross per annum, will be capped at $35k secured lend',
              summary:
                'If under 26years old, and earning less than $70k gross per annum, will be capped at $35k secured lend\n\n\nDiamond, Platinum, and Gold\n$10,000 - $100,000\n\nSilver\n$10,000 - $68,000\n\nIf under 26years old, and earning less than $70k gross per annum, will be capped at $35k secured lend',
            },
          },
        },
        'loan-reason': {
          'applicant-type': 'Consumer',
          name: 'Loan Reason',
          data: {
            unsecured: {
              label: 'Expand for Full List',
              summary:
                'Wisr will fund for the following purposes:\nPrivate Sale, Dealership Purchase or Refinance of:-\n* Cars\n* Light Commercial\n* Caravans\n* Camper Trailers\n\nDebt consolidation (not including tax or private debts)\nDebt consolidation + extra funds (up to 50% of total loan)\nHome Improvements (for asset-backed applicants only)\nGap Finance',
            },
          },
        },
        'loan-terms': {
          'applicant-type': 'Consumer',
          name: 'Loan Terms',
          data: {
            secured: {
              label: '36 - 84mths',
              summary:
                '3, 5 and 7 year options only.\n\nAsset cannot be over 5 years old to be considered for an 84 month loan term',
            },
            unsecured: {
              label: '36-84 Months',
              summary: 'Only 36, 60 and 84 month loan periods are acceptable',
            },
          },
        },
        ltvlvr: {
          'applicant-type': 'Consumer',
          name: 'LTV/LVR',
          data: {
            secured: {
              label: '150%',
              summary:
                'Maximum LTV of 150% Glasses Retail value \n\nNote:\n1.5% rate add on for LTV over 130% \nCars =/>11 years at the end of loan limited to 130% LVR\nLends over $80k max 110% LVR',
            },
          },
        },
        'negative-equity': {
          'applicant-type': 'Consumer',
          name: 'Negative Equity',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Must fit within LVR',
            },
          },
        },
        'non-borrowing-spouse': {
          'applicant-type': 'Consumer',
          name: 'Non-Borrowing Spouse',
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Wisr will split expenses with non-borrowing spouse \n\nNeed x2 partner payslips/employment contract if new in job or NOA if Self-employed/sole trader\r\n\n\nWill split mortgage expense if joint on credit file',
            },
          },
        },
        'pay-advance': {
          'applicant-type': 'Consumer',
          name: 'Pay Advance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Will treat them the same as a a payday loan.\r\n\nSo if there is >1 active or closed Payday loan or pay advanace (can have up to 3 credit transactions) in the last 3mth bank statements then it will knockout',
            },
          },
        },
        'pay-day-lender': {
          'applicant-type': 'Consumer',
          name: 'Pay Day Lender',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Allows applicants with an existing payday loan or pay advance loan\r\n\n\nApplicant can only have one active or closed payday loan in 3mth bank statements (can be consolidated)\r\n\nWill knockout if:\r\n* 2 or more in the last 90 days (whether active or closed)\r\n* there is a dishonour on a Payday loan',
            },
          },
        },
        'payday-lender': {
          'applicant-type': 'Consumer',
          name: 'Payday Lender',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Allows applicants with existing payday loan\n\nApplicant can only have one active or closed payday loan in 3mth bank\r\nstatements (can be consolidated)\n\r\nWill decline if:\r\n* 2 or more in the last 90 days (whether active or closed)\r\n* More than 3 salary advance credit transactions in the last 90 day',
            },
          },
        },
        'payment-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Calculation',
          data: {
            secured: {
              label: 'Expand to See More',
              summary: 'Weekly - Divide monthly payment by 4\r\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'payment-frequency': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency',
          data: {
            secured: {
              label: 'M / F / W',
              summary: 'Weekly, Fortnightly, Monthly',
            },
            unsecured: {
              label: 'W/F/M',
              summary: 'Weekly, Fortnightly, Monthly',
            },
          },
        },
        'payment-frequency-calculation': {
          'applicant-type': 'Consumer',
          name: 'Payment Frequency & Calculation',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Weekly, Fortnightly & Monthly \n\nWeekly - Divide monthly payment by 4\n\nFortnightly - Divide monthly payment by 2',
            },
          },
        },
        'private-sale': {
          'applicant-type': 'Consumer',
          name: 'Private Sale',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Wisr can facilitiate Verimoto inspection and private sale invoice',
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary:
                'Minimum 3 months payment history\n  \nApplicant must have no arrears or dishonours within the last 3 months\r\n\nVehicle inspection required',
            },
          },
        },
        'remote-locations': {
          'applicant-type': 'Consumer',
          name: 'Remote Locations',
          data: {
            secured: {
              label: 'No postcode restrictions',
              summary: 'No postcode restrictions',
            },
          },
        },
        'repayment-history': {
          'applicant-type': 'Consumer',
          name: 'Repayment History',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                "Adverse Repayment history:\n\r\n* '4' or more or any 'X' in the last 24 months on any open or closed accounts\r\n* '2' or more as the most recent RHI for open accounts\n\r\nFinancial Hardship Indicators (A or V) for Loan Purposes excluding Debt\r\nConsolidation:\r\n* A or V within the last 3 months on any open or closed accounts\r\n* A or V within the last 12 months & RHI > 0 in last 3 months\n\r\nFinancial Hardship Indicators (A or V) for Loan Purposes for Debt\r\nConsolidation:\r\n* A or V AND RHI > 0 both within last 3 months on any open or closed\r\naccounts",
            },
          },
        },
        security: {
          'applicant-type': 'Consumer',
          name: 'Security',
          data: {
            unsecured: {
              label: 'Yes',
              summary:
                'Secured Lite product available\n\nWisr may ask to take security over a vehicle to support an approval for a personal loan',
            },
          },
        },
        'settlement-information': {
          'applicant-type': 'Consumer',
          name: 'Settlement Information',
          data: {
            unsecured: {
              label: 'See Below',
              summary:
                'Settlement Funds Transfer:\r\nSettlement runs occur at 11am and 3:45pm Mon-Fri. Funds disbursed\r\nwithin ~90mins of these times\r\nReal-time transfers available via exception\n\r\nBefore Loan Documents & Settlement:\r\nSigned Loan Documents - Sent via Email from Wisr\n\r\nID Verse link for ID verification sent to and completed by client once loan is\r\napproved\n\r\nPlease Note: The above documents are based on a standard approval with\r\nno conditions, the lender may request additional documents at any time',
            },
            secured: {
              label: 'Expand to See More',
              summary:
                'Settlement Funds Transfer:\nSettlement runs occur at 11am and 3:45pm Mon-Fri. Funds disbursed  within ~90mins of these times\nReal-time transfers available via exception\n\nBefore Loan Documents:\nTax Invoice/Private Sale Documents\n\nRequired for Settlement:\nSigned Loan Documents - Sent via Email from Wisr\n\nCertificate of Currency noting "Wisr Finance Pty Ltd" as the interested party. Must be a valid policy active from date of desired settlement, be held for market value and note VIN or Rego.\n\nID Verse link for ID verification sent to and completed by client once loan is approved\r\n\nPlease Note: The above documents are based on a standard approval with no conditions, the lender may request additional documents at any time',
            },
          },
        },
        'supplemental-income': {
          'applicant-type': 'Consumer',
          name: 'Supplemental Income',
          data: {
            secured: {
              label: 'Expand for Full List',
              summary:
                'Allows the following income types to be considered for supplimental\nincome:\n\n100% Taxable & Sole Source Income \n* Salary & Wages\n* Other Job\n* Committed insurance Payments (income protection)\n* Government Super Schemes\n\n100% Non-taxable & Sole Source Income \n* VET Affairs Pension\n* Aged Pension including overseas pension\n\n80% Taxable & Sole Source Income\n* Rental Income\n* Investment Income - Interests\n* Investment Income - Dividends\n\n100% Non-taxable & Suporting Income\n* Disability Pension\n* Child Support Payments\n* Family Tax A&B\n* Carers Pension\n* Carers Allowance\n\n80% Taxable & Supporting Income\n* Commission/Bonuses\n* Overtime\n\n80% Non-taxable & Supporting Income\n* Parental Leave (see below)\n* Rent Assistance\n* Youth Allowance\n\nCasual employment - Where an applicant is <9 months casual, their\nincome will be shaded, using approximately 80%\n\nChild Support Income for Child Support Payments will be accepted if:\n* The payments are paid by an approved Australian Government Agency\n* Child support payments are expected to be received during the full term of\nthe loan\n* Direct payment arrangements can be considered (judgement call\nmitigated by sighting consistent and regular payments)\n\nParental Leave considered if:\n* Return to work </= 3 months - letter from employer required\n* Return to work > 3 months - need to service on verifiable parental leave\nincome\n\n* About to commence - needds to service on verifiable parent leave income\n\nFamily Allowance & Parenting Payments\nWisr will confirm the age of the dependent(s) when Family Allowance is\nrequired to meet servicing (to ensure that the entitlement is ongoing during\nthe term of the loan)\n\nWill not accept:\nJob Seeker\nWork Cover\nNDIS Payments',
            },
          },
        },
        'supplementary-income': {
          'applicant-type': 'Consumer',
          name: 'Supplementary Income',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Allows the following income types to be considered for supplimental\nincome:\n\n100% Taxable & Sole Source Income \n* Salary & Wages\n* Other Job\n* Committed insurance Payments (income protection)\n* Government Super Schemes\n\n100% Non-taxable & Sole Source Income \n* VET Affairs Pension\n* Aged Pension including overseas pension\n\n80% Taxable & Sole Source Income\n* Rental Income\n* Investment Income - Interests\n* Investment Income - Dividends\n\n100% Non-taxable & Supporting Income\n* Disability Pension\n* Child Support Payments\n* Family Tax A&B\n* Carers Pension\n* Carers Allowance\n\n80% Taxable & Supporting Income\n* Commission/Bonuses\n* Overtime\n\n80% Non-taxable & Supporting Income\n* Parental Leave (see below)\n* Rent Assistance\n* Youth Allowance\n\nCasual employment - Where an applicant is <9 months casual, their\nincome will be shaded, using approximately 80%\n\nChild Support Income for Child Support Payments will be accepted if:\n* The payments are paid by an approved Australian Government Agency\n* Child support payments are expected to be received during the full term of\nthe loan\n* Direct payment arrangements can be considered (judgement call\nmitigated by sighting consistent and regular payments)\n\nParental Leave considered if:\n* Return to work </= 3 months - letter from employer required\n* Return to work > 3 months - need to service on verifiable parental leave\nincome\n\n* About to commence - needs to service on verifiable parent leave income\n\nFamily Allowance & Parenting Payments\nWisr will confirm the age of the dependent(s) when Family Allowance is\nrequired to meet servicing (to ensure that the entitlement is ongoing during\nthe term of the loan)\n\nWill not accept:\nJob Seeker\nWork Cover\nNDIS Payments',
            },
          },
        },
        'supporting-documents': {
          'applicant-type': 'Consumer',
          name: 'Supporting Documents',
          data: {
            unsecured: {
              label: 'Expand to See More',
              summary:
                '• Privacy Consent\r\n • Signed Privacy Consent & Credit Guide\r\nIf referring to Nodifi, a link is automatically sent to the client via SMS upon\r\nsubmission to sign a Nodifi privacy and credit guide electronically.\r\n• Identification\r\n• Medicare Card\n\n• Proof of Income:\r\nPAYG: 2x most recent and consecutive payslips & 90 days illion bank\r\nstatements - Nodifi will send the illion link via SMS\r\nSelf Employed: Last 90 days business bank statements & most recent ITR &\r\nNOA\r\nRental Income: Current, executed lease agreement\r\nCentrelink: Most recent Centrelink Income Statement\r\nRenters: Current lease agreement OR most recent rent receipt showing all\r\nnames and rent amount required IF the decalred rent payments are not\r\nevident in bank statements or the rental cost is shared\r\n\n• Proof of Property Ownership\r\nMost recent rates Notice\r\nOR\r\nTitle Search\r\n\nNon-Borrowing Spouse Income verified by:\r\n* Regular pay credit in a bank statement\r\n* 1 recent payslip (PAYG employees)\r\n* Recent NOA (self-employed, PAYG in a family business)',
            },
            secured: {
              label: 'Expand for Full List',
              summary:
                'Privacy Consent\r\nSigned Privacy Consent & Credit Guide \r\nIf referring to Nodifi, a link is automatically sent to the client via SMS upon submission to sign a Nodifi privacy and credit guide electronically.\r\n\r\n\r\nIdentification\r\nDrivers Licence\r\n1 form of secondary ID from:\r\nMedicare card\r\nPassport \r\n\r\nBank Statements:\r\nRequired on most deals, unless a secured pasenger vehicle and fits criteria:\r\n* Car only (Private Sale or Dealer)\r\n* Equifax OneScore =/> 640 | Wisr Score =/> 730\r\n* Full Time, Part Time or Casual (if casual, must be =/> 9 months casual)\r\n* Owner, Buyer or Renter\r\n* vehicle age < 10 years (from compliance date) at end of loan term\r\n* LVR </= 130%\r\n* Net Servicing Ratio 1.1\r\n* Sole applicants only\r\n* No small amount credit (Payday), Salary Advance enquiries or open facilities in credit report\r\n*  <$80k inclusive of fees\r\n\r\n\r\nProof of Income\r\nPAYG: 2x most recent and consecutive payslips\r\nRental Income: Current, executed lease agreement\r\nCentrelink: Most recent Centrelink Income Statement \r\nSelf Employed: Last 90 days business bank statements & most recent ITR & NOA\r\n\r\nRenters: \r\nCurrent lease agreement OR most recent rent receipt showing all names and rent amount required IF the decalred rent payments are not evident in bank statements or the rental cost is shared\r\n\r\nProof of Property Ownership\r\nMost recent rates Notice\r\nOR\r\nTitle Search\r\n\r\nNon-Borrowing Spouse Income verified by:\r\n* Regular pay credit in a bank statement\r\n* 1 recent payslip (PAYG employees)\r\n* Recent NOA (self-employed, PAYG in a family business)',
            },
          },
        },
        tiering: {
          'applicant-type': 'Consumer',
          name: 'Tiering',
          data: {
            secured: {
              label: '4 Tiers',
              summary:
                "Credit Score Based\n\n 835+\n730-834\n640-729\n580-639\n\nEquifax OneScore combined with WisR's internal scoring metrics",
            },
          },
        },
        upgrades: {
          'applicant-type': 'Consumer',
          name: 'Upgrades',
          data: {
            secured: {
              label: 'No',
              summary: 'Will not allow tier upgrades',
            },
          },
        },
        visas: {
          'applicant-type': 'Consumer',
          name: "Visa's",
          data: {
            secured: {
              label: 'Expand to See More',
              summary:
                'Australian Citizens or Permanent Residents\r\n\nNZ Citizens (444 Visa Holders) OK if:\r\n* Credit file in Australia =/> 6 months old\r\n* Has Green Medicare Card\r\n* Has Australian Driver License',
            },
            unsecured: {
              label: 'Expand to See More',
              summary:
                'Australian Citizens or Permanent Residents\n\r\nNZ Citizens (444 Visa Holders) OK if:\r\n* Credit file in Australia =/> 6 months old\r\n* Has Green Medicare Card\r\n* Has Australian Driver License',
            },
          },
        },
      },
    },
    contacts: {
      'Broker Support': [
        {
          name: 'Broker Support',
          type: 'Broker Support',
          email: 'contact@wisr.com.au',
          phone: '1300140008',
          position: null,
        },
      ],
      'Customer Support': [
        {
          name: 'Customer Support',
          type: 'Customer Support',
          email: 'contact@wisr.com.au',
          phone: '1300992007',
          position: null,
        },
      ],
      Individual: {
        'New South Wales': [
          {
            name: 'Nicole Evans',
            type: 'Individual',
            email: 'n.evans@wisr.com.au',
            phone: '0419 547 623',
            position: 'Senior BDM',
          },
          {
            name: 'Paige Hammond',
            type: 'Individual',
            email: 'p.hammond@wisr.com.au',
            phone: '0448 244 380',
            position: 'BDM',
          },
          {
            name: 'Ultan Duggan',
            type: 'Individual',
            email: 'u.duggan@wisr.com.au',
            phone: '0408 688 460',
            position: 'BDM',
          },
        ],
        Queensland: [
          {
            name: 'Nicole Evans',
            type: 'Individual',
            email: 'n.evans@wisr.com.au',
            phone: '0419 547 623',
            position: 'Senior BDM',
          },
          {
            name: 'Paige Hammond',
            type: 'Individual',
            email: 'p.hammond@wisr.com.au',
            phone: '0448 244 380',
            position: 'BDM',
          },
        ],
        'Australian Capital Territory': [
          {
            name: 'Nicole Evans',
            type: 'Individual',
            email: 'n.evans@wisr.com.au',
            phone: '0419 547 623',
            position: 'Senior BDM',
          },
        ],
        'Northern Territory': [
          {
            name: 'Nicole Evans',
            type: 'Individual',
            email: 'n.evans@wisr.com.au',
            phone: '0419 547 623',
            position: 'Senior BDM',
          },
          {
            name: 'Paige Hammond',
            type: 'Individual',
            email: 'p.hammond@wisr.com.au',
            phone: '0448 244 380',
            position: 'BDM',
          },
        ],
        Victoria: [
          {
            name: 'Simon Arsenis',
            type: 'Individual',
            email: 's.arsenis@wisr.com.au',
            phone: '0427 350 434',
            position: 'BDM',
          },
          {
            name: 'Simon Arsenis',
            type: 'Individual',
            email: 's.arsenis@wisr.com.au',
            phone: '0427 350 434',
            position: 'BDM',
          },
        ],
        Tasmania: [
          {
            name: 'Simon Arsenis',
            type: 'Individual',
            email: 's.arsenis@wisr.com.au',
            phone: '0427 350 434',
            position: 'BDM',
          },
          {
            name: 'Simon Arsenis',
            type: 'Individual',
            email: 's.arsenis@wisr.com.au',
            phone: '0427 350 434',
            position: 'BDM',
          },
        ],
        'South Australia': [
          {
            name: 'Mustafa Genc',
            type: 'Individual',
            email: 'm.genc@wisr.com.au',
            phone: '0427718135',
            position: 'BDM',
          },
        ],
        'Western Australia': [
          {
            name: 'Mustafa Genc',
            type: 'Individual',
            email: 'm.genc@wisr.com.au',
            phone: '0427718135',
            position: 'BDM',
          },
        ],
      },
    },
    tags: null,
  },
];
