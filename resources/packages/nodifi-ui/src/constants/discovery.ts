export const ConsolidatedGroupTab = 'consolidated-group' as const;

export const IdInformationDefaultValues = {
  driversLicence: {
    licenceNumber: '',
    expiryDate: null,
    state: null,
    cardNumber: '',
    hasDriversLicenseInformation: false,
  },
  medicare: {
    number: '',
    cardPosition: '',
    expiryDate: null,
    cardType: null,
    hasMedicareInformation: false,
  },
  passport: {
    number: '',
    countryOfIssue: null,
    issueDate: null,
    expiryDate: null,
    hasPassportInformation: false,
  },
  proofOfAge: {
    number: '',
    state: null,
    hasProofOfAgeInformation: false,
  },
};
