export const business: App.ApplicationForms.Data.Responses.BusinessData = {
  id: 'b1',
  entityType: {
    id: '1',
    name: 'Company',
  },
  industry: null,
  abn: '',
  acn: '',
  name: 'Business Name 1',
  legalEntityName: 'Legal Entity Name 1',
  businessName: 'Business Name 1',
  website: '',
  abnRegistrationDate: null,
  gstRegistrationDate: null,
  businessNotes: '',
  address: null,
  financialScorecardId: '',
};

export const entity: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData = {
  id: 'e1',
  business,
  existingLending: {
    value: '1000000',
    currency: 'USD',
  },
  existingRepayment: {
    value: '1000000',
    currency: 'USD',
  },
  proposedLending: {
    value: '1000000',
    currency: 'USD',
  },
  proposedRepayment: {
    value: '1000000',
    currency: 'USD',
  },
  facilities: [
    {
      key: 'F1',
      product: 'Asset Finance',
      lender: 'Lender 1',
      existingLoan: {
        value: '10000',
        currency: '$10,000',
      },
      existingRepayment: {
        value: '10000',
        currency: '$10,000',
      },
      proposedLoan: {
        value: '10000',
        currency: '$10,000',
      },
      proposedRepayment: {
        value: '10000',
        currency: '$10,000',
      },
      securedBy: ['abc123', 'def456'],
    },
  ],
  securities: [
    {
      key: 'abc123',
      description: 'I am a security look at me',
    },
    {
      key: 'def456',
      description: 'I am another security look at me',
    },
  ],
};

export const scenario: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData = {
  id: '1',
  name: 'Scenario 1',
  description: 'Description',
  securityComments: 'Some security comments',
  proposedCreditConditions: 'Some proposed credit conditions',
  proposedPricing: '5000',
  recommendations: 'Some recommendations',
  debtServicingMethod: 'Select Businesses',
  debtServicingBusinesses: [],
  proposedLending: {
    value: '1000000',
    currency: '$1,000,000',
  },
  entities: [
    {
      id: 'e1',
      business,
      existingLending: {
        value: '1000000',
        currency: '$1,000,000',
      },
      existingRepayment: {
        value: '1000000',
        currency: '$1,000,000',
      },
      proposedLending: {
        value: '1000000',
        currency: '$1,000,000',
      },
      proposedRepayment: {
        value: '1000000',
        currency: '$1,000,000',
      },
      facilities: [],
      securities: [],
    },
  ],
  hasConsolidatedGroup: false,
  hasSummarisedFinancials: false,
};

export const scenario2: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData = {
  id: '2',
  name: 'Scenario 2',
  description: 'Description 2',
  securityComments: 'Security Comments 2',
  proposedCreditConditions: 'Proposed Credit Conditions 2',
  proposedPricing: '20000000',
  recommendations: 'Recommendations 2',
  debtServicingBusinesses: [],
  proposedLending: {
    value: '1000000',
    currency: '$1,000,000',
  },
  debtServicingMethod: 'Select Businesses',
  entities: [
    {
      id: 'e1',
      business,
      existingLending: {
        value: '1000000',
        currency: '$1,000,000',
      },
      existingRepayment: {
        value: '1000000',
        currency: '$1,000,000',
      },
      proposedLending: {
        value: '1000000',
        currency: '$1,000,000',
      },
      proposedRepayment: {
        value: '1000000',
        currency: '$1,000,000',
      },
      facilities: [],
      securities: [],
    },
  ],
  hasConsolidatedGroup: false,
  hasSummarisedFinancials: false,
};

export const scenarios: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData[] = [
  scenario,
  scenario2,
];
