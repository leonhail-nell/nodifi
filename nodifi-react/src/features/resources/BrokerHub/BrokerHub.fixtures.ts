export const consumerResources = [
  {
    name: 'ANZ',
    logo: 'lender-logo-anz',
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
                'As Long As Negative Credit Score Above 300 And No Other Adverse Risk Indicators (refer Product Guide) Assessment Can Proceed',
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
                'Equifax Apply Negative Score of 300 (unless homeowner,\nprevious ACL customer or discharged bankrupt).\n\nUse Equifax Negative data. \nEquifax Apply Negative Score <400: 80% Max LVR',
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
                'As Long As Negative Credit Score Above 300 And No Other Ari’s (refer Product Guide) Assessment Can Proceed',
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
                'Full time:\nMinimum 1 month*\n\nPart time:\nMinimum 1 month*\n\nCasual:\n Minimum 3 months\nWill take up to 90% if employed for less than 12 months\nWill take up to 80% if employed for less than 6 months\n\nSeasonal:\nMinimum 6 Months\nWill take up to 90% and NEGATIVE APPLY SCORE MUST BE 700+\n\n*If on probation, previous employment must be in the same industry. Otherwise, the minimum employment period is 3mths. Will not complete an employment check',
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
                'Maximum LTV of 160% Retail value \n\nTotal amount of credit < $30k - 160% max LVR\nTotal amount of credit > $30k  - 140% max LVR\nBridging Visas, repairable write-offs and remote locations - 80% max LVR\nEquifax Negativve Credit Score <400 - 80% max LVR',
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
                "Private sale Invoice, noting the following:\n\nBuyers Details – Applicant’s full name and residential address\nVendor Details – Sellers full name and residential address\nVehicle Description – Make, Model, Colour, Compliance Date, Build Date, VIN, Engine number, Registration & Km’s\nVehicle price, Deposit, and balance payable\nBank Details - Vendors Name, BSB, Account Number, Financial Institute\nFull name- Date and Signature of both Buyer and Vendor\n\nPhotos of Vehicle:\n\nPhoto of Odometer (Dashboard showing instrument cluster including current odometer reading)\nVin Plate\nPhoto of Exterior - Front, Back, Driver's side & Passenger side\nPhoto of Interior – (showing transmission)\n \nVendors details:\n\nCopy of driver’s license\nVendors contact number (we confirm banking)\n Bank statement showing BSB, Account Number and Vendor’s name\n\nRego and Roadworthy:\n\nCurrent Registration\nCopy of Roadworthy Cert or Safety check (Only required if based in ACT/VIC/QLD)",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Refinancing Available',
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
                'The maturity date of the loan term must be 6 months before Visa expiry.  \nTemporary visa holders must have a minimum of 25 months\nremaining until their visa expires\n\nSOME Bridging Visas accepted. Must be applying for Permanent Residency (including Partner Visa)\n\n820 visa is acceptable and under the bridging Visa rules therefore subject to 80% LVR \n\nNormal Employment guidelines must be met, along with:\n\n•Minimum negative credit score of 500 \n\n• No more than 1 adverse risk indicator (see product guide)\n\n• Visa status must be confirmed in submission notes, along with an immigration letter and passport. \n\n• Max LVR 80% for all visa applicants\n\nAll other bridging visas excluded (if not applying for permanent residency)\n\nPLEASE NOTE - All Visa applicants will incur a 1% interest add-on',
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
  },
  {
    name: 'Alex Bank',
    logo: 'lender-logo-alexbank',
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
              summary:
                'Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old Applicant must be atleast 18 years old',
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
                'As Long As Negative Credit Score Above 300 And No Other Adverse Risk Indicators (refer Product Guide) Assessment Can Proceed',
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
                'Equifax Apply Negative Score of 300 (unless homeowner,\nprevious ACL customer or discharged bankrupt).\n\nUse Equifax Negative data. \nEquifax Apply Negative Score <400: 80% Max LVR',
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
                'As Long As Negative Credit Score Above 300 And No Other Ari’s (refer Product Guide) Assessment Can Proceed',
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
                'Full time:\nMinimum 1 month*\n\nPart time:\nMinimum 1 month*\n\nCasual:\n Minimum 3 months\nWill take up to 90% if employed for less than 12 months\nWill take up to 80% if employed for less than 6 months\n\nSeasonal:\nMinimum 6 Months\nWill take up to 90% and NEGATIVE APPLY SCORE MUST BE 700+\n\n*If on probation, previous employment must be in the same industry. Otherwise, the minimum employment period is 3mths. Will not complete an employment check',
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
                'Maximum LTV of 160% Retail value \n\nTotal amount of credit < $30k - 160% max LVR\nTotal amount of credit > $30k  - 140% max LVR\nBridging Visas, repairable write-offs and remote locations - 80% max LVR\nEquifax Negativve Credit Score <400 - 80% max LVR',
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
                "Private sale Invoice, noting the following:\n\nBuyers Details – Applicant’s full name and residential address\nVendor Details – Sellers full name and residential address\nVehicle Description – Make, Model, Colour, Compliance Date, Build Date, VIN, Engine number, Registration & Km’s\nVehicle price, Deposit, and balance payable\nBank Details - Vendors Name, BSB, Account Number, Financial Institute\nFull name- Date and Signature of both Buyer and Vendor\n\nPhotos of Vehicle:\n\nPhoto of Odometer (Dashboard showing instrument cluster including current odometer reading)\nVin Plate\nPhoto of Exterior - Front, Back, Driver's side & Passenger side\nPhoto of Interior – (showing transmission)\n \nVendors details:\n\nCopy of driver’s license\nVendors contact number (we confirm banking)\n Bank statement showing BSB, Account Number and Vendor’s name\n\nRego and Roadworthy:\n\nCurrent Registration\nCopy of Roadworthy Cert or Safety check (Only required if based in ACT/VIC/QLD)",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Refinancing Available',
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
                'The maturity date of the loan term must be 6 months before Visa expiry.  \nTemporary visa holders must have a minimum of 25 months\nremaining until their visa expires\n\nSOME Bridging Visas accepted. Must be applying for Permanent Residency (including Partner Visa)\n\n820 visa is acceptable and under the bridging Visa rules therefore subject to 80% LVR \n\nNormal Employment guidelines must be met, along with:\n\n•Minimum negative credit score of 500 \n\n• No more than 1 adverse risk indicator (see product guide)\n\n• Visa status must be confirmed in submission notes, along with an immigration letter and passport. \n\n• Max LVR 80% for all visa applicants\n\nAll other bridging visas excluded (if not applying for permanent residency)\n\nPLEASE NOTE - All Visa applicants will incur a 1% interest add-on',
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
  },
  {
    name: 'FinanceOne',
    logo: 'lender-logo-finance1',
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
                'As Long As Negative Credit Score Above 300 And No Other Adverse Risk Indicators (refer Product Guide) Assessment Can Proceed',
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
                'Equifax Apply Negative Score of 300 (unless homeowner,\nprevious ACL customer or discharged bankrupt).\n\nUse Equifax Negative data. \nEquifax Apply Negative Score <400: 80% Max LVR',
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
                'As Long As Negative Credit Score Above 300 And No Other Ari’s (refer Product Guide) Assessment Can Proceed',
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
                'Full time:\nMinimum 1 month*\n\nPart time:\nMinimum 1 month*\n\nCasual:\n Minimum 3 months\nWill take up to 90% if employed for less than 12 months\nWill take up to 80% if employed for less than 6 months\n\nSeasonal:\nMinimum 6 Months\nWill take up to 90% and NEGATIVE APPLY SCORE MUST BE 700+\n\n*If on probation, previous employment must be in the same industry. Otherwise, the minimum employment period is 3mths. Will not complete an employment check',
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
                'Maximum LTV of 160% Retail value \n\nTotal amount of credit < $30k - 160% max LVR\nTotal amount of credit > $30k  - 140% max LVR\nBridging Visas, repairable write-offs and remote locations - 80% max LVR\nEquifax Negativve Credit Score <400 - 80% max LVR',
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
                "Private sale Invoice, noting the following:\n\nBuyers Details – Applicant’s full name and residential address\nVendor Details – Sellers full name and residential address\nVehicle Description – Make, Model, Colour, Compliance Date, Build Date, VIN, Engine number, Registration & Km’s\nVehicle price, Deposit, and balance payable\nBank Details - Vendors Name, BSB, Account Number, Financial Institute\nFull name- Date and Signature of both Buyer and Vendor\n\nPhotos of Vehicle:\n\nPhoto of Odometer (Dashboard showing instrument cluster including current odometer reading)\nVin Plate\nPhoto of Exterior - Front, Back, Driver's side & Passenger side\nPhoto of Interior – (showing transmission)\n \nVendors details:\n\nCopy of driver’s license\nVendors contact number (we confirm banking)\n Bank statement showing BSB, Account Number and Vendor’s name\n\nRego and Roadworthy:\n\nCurrent Registration\nCopy of Roadworthy Cert or Safety check (Only required if based in ACT/VIC/QLD)",
            },
          },
        },
        refinance: {
          'applicant-type': 'Consumer',
          name: 'Refinance',
          data: {
            secured: {
              label: 'Yes',
              summary: 'Refinancing Available',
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
                'The maturity date of the loan term must be 6 months before Visa expiry.  \nTemporary visa holders must have a minimum of 25 months\nremaining until their visa expires\n\nSOME Bridging Visas accepted. Must be applying for Permanent Residency (including Partner Visa)\n\n820 visa is acceptable and under the bridging Visa rules therefore subject to 80% LVR \n\nNormal Employment guidelines must be met, along with:\n\n•Minimum negative credit score of 500 \n\n• No more than 1 adverse risk indicator (see product guide)\n\n• Visa status must be confirmed in submission notes, along with an immigration letter and passport. \n\n• Max LVR 80% for all visa applicants\n\nAll other bridging visas excluded (if not applying for permanent residency)\n\nPLEASE NOTE - All Visa applicants will incur a 1% interest add-on',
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
  },
];

export const commercialResources = [
  {
    name: 'ANGLE',
    logo: 'lender-logo-angle',
    categories: ['prime'],
    'applicant-types': ['Commercial'],
    'loan-types': ['Secured'],
    'box-folder-id': '120255076230',
    facets: {
      commercial: {
        'abn-continuity': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'Yes',
              summary: 'Angle will look at continuation from 1 ABN type to another, eg sole-trader to company',
            },
          },
        },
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
        'abn-length': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: '2 Years',
              summary:
                'Applicant must have held their ABN for at least 2 years to be eligble for Low Doc applications\n\nIf under 2 years, they have a startup policy, which can be referenced in the startup checklist',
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
          name: null,
          data: {
            'no-doc': {
              label: 'Heavy Vehicles\nLight Vehicles\nMore',
              summary:
                'Primary Assets\nCars\nCommercial Vehciles / Rigid Trucks (No Prime Movers)\nMini-Buses and Route Buses (up to 25 seats)\nCaravans \nTrailers\nYellow Goods with wheels and tracks\nMaterial Handling\nWheeled and Tracked Equipment\n\nSecondary Assets\nIndustrial Plant Equipment\nEngineering, Woodworking, Mechanical Equipment\nMedical and Dental\nPrinting Equipment\nNon-wheeled construction\n\nTertiary Assets (must be movable and have a serial number)\nOffice Equipment, \nTelephony\nIT Equipment\nSolar\nGym Equipment (NEW Only)\nPortable Buildings & Shipping Containers',
            },
            secured: {
              label: 'Expand for Full List',
              summary:
                'Primary Assets Include\n- Motor vehicles – up to 4.5T - max\npurchase price $250K\n- Grey Imports (Licensed dealership only)\n- Material handling/ forklifts\n- Access equipment (boom / scissor lifts)\n- Commercial Vehicles / Rigid Trucks\n- Buses/coach up to 25 seats\n- Trailers , Caravans\n- Agricultural machinery and equipment\n- Yellow Goods – wheels or tracked\n- Wheeled construction and earth moving\nequipment (non-mining)\n- Specialised food trucks\n\nSecondary Assets Include\n- Medical/ dental/ laboratory equipment\n- Non wheeled construction\n- Attachments (non fixed) -earthmoving,\nagricultural etc.\n- Plant services (compressors and\ngenerators)\n- Printing and packing equipment\n- Lathes\n- Concrete cutters\n- Forestry machinery and equipment\n- Engineering / toolmaking equipment\n- Woodworking and metalworking\nequipment\n- Mechanical workshop equipment\n- Food manufacturing equipment\n- Bakery plant & equipment (non fixed)\n- Civil Construction equipment\n- Road making equipment\n\nTertiary Assets Include (must be movable and have a serial number)\n- Business telephone systems\n- Fitness equipment (new)\n- POS systems\n- AV and video conferencing\n- IT equipment (hardware only)\n- Solar & Renewable energy\n(premises must be owned)\n- Portable buildings\n- Shipping containers\n- Catering and hospitality\nequipment\n- Telephones & PABX systems\n- Vending machines\n- GPS systems (must be free\nstanding - not attached)\n- LED lighting\n- Beauty Equipment',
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
        'credit-reference-required': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'No',
              summary: 'Angle will not request a credit reference as part of a low doc application',
            },
          },
        },
        'credit-score': {
          'applicant-type': 'Commercial',
          name: 'Credit Score',
          data: {
            secured: {
              label: 'Minimum 500',
              summary: 'Minimum 500 for up to $150,000\nMinimum 550 for $150k - $250k\nMinimum 650 for over $250k',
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
            'no-doc': {
              label: 'Some acceptable',
              summary:
                'No Financial defaults on credit file (paid or unpaid)\n\nTelco or Utility defaults may be accepted, if paid and under $2500 - minimum credit scoring still applies',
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
        'financial-documents-required': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'Nil',
              summary: 'No financial documentation requested as part of a No Doc application',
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
        'gst-length': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'No',
              summary:
                'GST registration not required. However, a higher rate will be applied if GST registration is less than 1 year.',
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
              label: 'Min: $2,000\nMax: $2,000,000',
              summary:
                'Minimum and Maximum lend amounts are based on the application type and length applicant has been in business\n\nMaxiumum lend for Motor Vehicles is $150k\n\nMotor Vehicles over $100k require a credit reference or 12 months mortgage statements.\n\n\nApplications over $250k require:\n6 months bank statements OR Accountant prepared financials\nATO portal running for 12 months\n\n\n\nCredit Score determines total exposure:\n500=<150,000\n550 = <$250,000\n650 = >$250,000',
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
        'max-asset-age': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: '20 Years',
              summary:
                'Primary Assets\nUp to 20 years old at END of term\n\nSecondary and Tertiary Assets\n Up to 5 years old at START of term\n\nGym Equipment\nNew Only',
            },
          },
        },
        'max-loan-amount': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'See More',
              summary:
                "Primary and Secondary\n$250,000\n\nMotor Vehicles\n$150,000\n\nMV's over $100k require a credit reference or a 12-month mortgage statement.\n\nTertiary\n$100,000",
            },
          },
        },
        'min-credit-score': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: '500',
              summary:
                'Applicant must have a minimum credit score of 500 on Veda 1.1 to be eligible for No Doc applications of up to $150,000\n\nApplicant must have a minimum credit score of 550 on Veda 1.1 to be eligible for No Doc applications of up to $250,000',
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
        'other-conditionsinformation': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'Nil',
              summary: 'No other applicant criteria or conditions for low doc applications',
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
        'property-ownership': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'No',
              summary:
                'Applicant is able to use Spousal Property Ownership to assist with qualification under low-doc, or mitigate having to put in a deposit. Angle will need proof of their relationship (eg. Marriage certificate, joint medicare, joint bankstatement) and rates notice within 90 days from the spouse or land title search. \n\nIf applicant/director or spouse is not property backed, Applicant will need to provide a minimum of 20% deposit\n\n No boarders of Living with parents',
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
                'Requirements are:\n\nIf mid term refinance, needs to be running for minimum 12 months\n\nRefinance of the payout amount only (no negative equity)\n\nAll refinances are full doc – 6 Bank statements and commitment schedule are required\n\nNew/proposed refinance repayment amount must be a maximum of 90% of existing repayment',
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
        'settlement-information': {
          'applicant-type': 'Commercial',
          name: 'Settlement Information',
          data: {
            secured: {
              label: null,
              summary: null,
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
        'vendor-type': {
          'applicant-type': 'Commercial',
          name: null,
          data: {
            'no-doc': {
              label: 'Dealer or Private',
              summary: 'No limitations on private sales for low doc loans',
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
        National: [
          {
            name: 'Mariya De-Groot',
            type: 'Individual',
            email: 'Mariya.Degroot@anglefinance.com.au',
            phone: '0409 556 484',
            position: 'Sales Manager',
          },
        ],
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
            name: 'Dylan Harvey',
            type: 'Individual',
            email: 'dylan.harvey@anglefinance.com.au',
            phone: '0410192905',
            position: 'Relationship Manager',
          },
        ],
      },
    },
  },
];
