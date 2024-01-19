export const ListQuotes = {
  data: [
    {
      id: 85,
      user: 'testing.admin',
      name: 'Quote 1',
      description: '',
      amountRequired: '40000',
      assetType: 'Motor Vehicle',
      type: 'Consumer Asset',
      results: [
        {
          lenderSlug: 'macquarie',
          lenderQuoteAlgorithmSlug: 'nod-asset-macquarie',
          name: 'Macquarie',
          monthlyPayment: {
            value: '4411.40',
            currency: '$4411.40',
          },
          termInMonths: 12,
          interestRate: '8.90',
          customerRate: '8.90',
          comparisonRate: '7.86',
          loanAmount: {
            value: '0.00',
            currency: '$0.00',
          },
          monthlyAccountFee: {
            value: '500.00',
            currency: '$500.00',
          },
          totalCommission: {
            value: '500.00',
            currency: '$500.00',
          },
          originationFee: {
            value: '500.00',
            currency: '$500.00',
          },
          bankSetupFee: {
            value: '250.00',
            currency: '$250.00',
          },
          amountFinanced: {
            value: '50750.00',
            currency: '$50750.00',
          },
          balloon: {
            value: '0.00',
            currency: '$0.00',
          },
          commission: {
            value: '0.00',
            currency: '$0.00',
          },
        },
        {
          lenderSlug: 'pepper',
          lenderQuoteAlgorithmSlug: 'nod-asset-pepper-consumer',
          name: 'Pepper Consumer',
          monthlyPayment: {
            value: '4411.40',
            currency: '$4411.40',
          },
          termInMonths: 12,
          interestRate: '8.90',
          customerRate: '8.90',
          comparisonRate: '7.86',
          loanAmount: {
            value: '0.00',
            currency: '$0.00',
          },
          monthlyAccountFee: {
            value: '500.00',
            currency: '$500.00',
          },
          totalCommission: {
            value: '500.00',
            currency: '$500.00',
          },
          originationFee: {
            value: '500.00',
            currency: '$500.00',
          },
          bankSetupFee: {
            value: '250.00',
            currency: '$250.00',
          },
          amountFinanced: {
            value: '50750.00',
            currency: '$50750.00',
          },
          balloon: {
            value: '0.00',
            currency: '$0.00',
          },
          commission: {
            value: '0.00',
            currency: '$0.00',
          },
        },
        {
          lenderSlug: 'afs',
          lenderQuoteAlgorithmSlug: 'nod-asset-afs',
          name: 'AFS',
          monthlyPayment: {
            value: '4411.40',
            currency: '$4411.40',
          },
          termInMonths: 12,
          interestRate: '8.90',
          customerRate: '8.90',
          comparisonRate: '7.86',
          loanAmount: {
            value: '0.00',
            currency: '$0.00',
          },
          monthlyAccountFee: {
            value: '500.00',
            currency: '$500.00',
          },
          totalCommission: {
            value: '500.00',
            currency: '$500.00',
          },
          originationFee: {
            value: '500.00',
            currency: '$500.00',
          },
          bankSetupFee: {
            value: '250.00',
            currency: '$250.00',
          },
          amountFinanced: {
            value: '50750.00',
            currency: '$50750.00',
          },
          balloon: {
            value: '0.00',
            currency: '$0.00',
          },
          commission: {
            value: '0.00',
            currency: '$0.00',
          },
        },
        {
          lenderSlug: 'wisr',
          lenderQuoteAlgorithmSlug: 'nod-asset-wisr-auto',
          name: 'Wisr Auto',
          monthlyPayment: {
            value: '4411.40',
            currency: '$4411.40',
          },
          termInMonths: 12,
          interestRate: '8.90',
          customerRate: '8.90',
          comparisonRate: '7.86',
          loanAmount: {
            value: '0.00',
            currency: '$0.00',
          },
          monthlyAccountFee: {
            value: '500.00',
            currency: '$500.00',
          },
          totalCommission: {
            value: '500.00',
            currency: '$500.00',
          },
          originationFee: {
            value: '500.00',
            currency: '$500.00',
          },
          bankSetupFee: {
            value: '250.00',
            currency: '$250.00',
          },
          amountFinanced: {
            value: '50750.00',
            currency: '$50750.00',
          },
          balloon: {
            value: '0.00',
            currency: '$0.00',
          },
          commission: {
            value: '0.00',
            currency: '$0.00',
          },
        },
      ],
      createdAt: '2023-11-29T10:54:00+00:00',
      updatedAt: '2023-11-29T10:54:00+00:00',
    },
  ],
  links: [
    {
      url: null,
      label: '&laquo; Previous',
      active: false,
    },
    {
      url: 'https://tenant.nodifidb.test/api/v2/quotes?page=1',
      label: '1',
      active: true,
    },
    {
      url: null,
      label: 'Next &raquo;',
      active: false,
    },
  ],
  meta: {
    current_page: 1,
    first_page_url: 'https://tenant.nodifidb.test/api/v2/quotes?page=1',
    from: 1,
    last_page: 1,
    last_page_url: 'https://tenant.nodifidb.test/api/v2/quotes?page=1',
    next_page_url: null,
    path: 'https://tenant.nodifidb.test/api/v2/quotes',
    per_page: 15,
    prev_page_url: null,
    to: 1,
    total: 1,
  },
};

export const GetQuote = {
  id: 85,
  user: 'testing.admin',
  name: 'copy testing - renamed',
  description: '',
  loanProduct: 'Consumer Asset',
  assetType: 'Motor Vehicle',
  assetSubType: '',
  vendorType: 'Dealer',
  vehicleCondition: 'Used',
  nvic: '',
  vehicleYear: '2023',
  vehiclePurchasePrice: 40000,
  deposit: 10000,
  tradeValue: 0,
  payoutAmount: 0,
  amountRequired: 40000,
  balloonRequested: 5000,
  termRequested: '84',
  paymentTerms: '',
  dateOfBirth: '1969-12-31',
  employmentType: 'Full-Time',
  residentialStatus: 'Mortgage - Owner Occupied',
  propertyOwner: true,
  creditDefaults: 'No Infringements',
  previousBankrupt: false,
  creditScore: '',
  requestedBrokerFee: '1000',
  customerRateReduction: '2',
  requestedWritingRate: '',
  abnRegisteredTerm: '',
  gstRegisteredTerm: '',
  businessIncomeVerificationMethod: '',
  results: [
    {
      lenderSlug: 'macquarie',
      lenderQuoteAlgorithmSlug: 'nod-asset-macquarie',
      name: 'Macquarie',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      totalCommission: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'pepper',
      lenderQuoteAlgorithmSlug: 'nod-asset-pepper-consumer',
      name: 'Pepper Consumer',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      totalCommission: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'afs',
      lenderQuoteAlgorithmSlug: 'nod-asset-afs',
      name: 'AFS',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      totalCommission: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'wisr',
      lenderQuoteAlgorithmSlug: 'nod-asset-wisr-auto',
      name: 'Wisr Auto',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      totalCommission: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
  ],
  template: 0,
  createdAt: '2023-11-29T10:54:00+00:00',
  updatedAt: '2023-11-29T10:54:00+00:00',
};

export const GeneratePdf = {
  'file-url': 'https://www.youtube.com/watch?v=oHg5SJYRHA0',
};

export const RunQuote = {
  name: 'Quote',
  description: 'Created: 30/11/2023}',
  loanProduct: 'Consumer Asset',
  assetType: 'Motor Vehicle',
  subAssetType: null,
  saleType: 'Private Sale',
  assetCondition: 'Used',
  nvic: null,
  assetYear: '2023',
  purchasePrice: 50000,
  deposit: 0,
  tradeInValue: 0,
  payoutAmount: 0,
  amountRequired: 50000,
  balloonRequested: 0,
  termRequested: '12',
  dateOfBirth: '2021-12-31T13:30:00.000Z',
  employmentStatus: 'Full-Time',
  residentialStatus: 'Boarder',
  propertyOwner: false,
  creditStatus: 'Paid Infringements',
  previouslyBankrupt: false,
  creditScore: '500',
  requestedBrokerFee: '500',
  customerDiscountRate: '2',
  template: false,
  results: [
    {
      lenderSlug: 'macquarie',
      lenderQuoteAlgorithmSlug: 'nod-asset-macquarie',
      name: 'Macquarie',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'pepper',
      lenderQuoteAlgorithmSlug: 'nod-asset-pepper-consumer',
      name: 'Pepper Consumer',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'afs',
      lenderQuoteAlgorithmSlug: 'nod-asset-afs',
      name: 'AFS',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
    {
      lenderSlug: 'wisr',
      lenderQuoteAlgorithmSlug: 'nod-asset-wisr-auto',
      name: 'Wisr Auto',
      monthlyPayment: {
        value: '4411.40',
        currency: '$4411.40',
      },
      termInMonths: 12,
      interestRate: '8.90',
      customerRate: '8.90',
      comparisonRate: '7.86',
      loanAmount: {
        value: '0.00',
        currency: '$0.00',
      },
      monthlyAccountFee: {
        value: '500.00',
        currency: '$500.00',
      },
      originationFee: {
        value: '500.00',
        currency: '$500.00',
      },
      bankSetupFee: {
        value: '250.00',
        currency: '$250.00',
      },
      amountFinanced: {
        value: '50750.00',
        currency: '$50750.00',
      },
      balloon: {
        value: '0.00',
        currency: '$0.00',
      },
      commission: {
        value: '0.00',
        currency: '$0.00',
      },
    },
  ],
};
