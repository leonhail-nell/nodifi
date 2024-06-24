export const ConsolidatedGroupTab = 'consolidated-group' as const;

export const IdInformationDefaultValues = {
  driversLicence: {
    licenceNumber: '',
    expiryDate: null,
    state: null,
    cardNumber: '',
  },
  medicare: {
    number: '',
    cardPosition: '',
    expiryDate: null,
    cardType: null,
  },
  passport: {
    number: '',
    countryOfIssue: null,
    issueDate: null,
    expiryDate: null,
  },
  proofOfAge: {
    number: '',
    state: null,
  },
};
