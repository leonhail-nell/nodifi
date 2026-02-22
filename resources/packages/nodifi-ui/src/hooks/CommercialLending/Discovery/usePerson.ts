import { clientApi } from '@nodifi/client-api';
import { NodifiEnumValuesCreditStatus, NodifiEnumValuesMaritalStatus } from '@nodifi/types';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';
import { EditPersonDetailsSchemaType } from '../../../schemas';

const transformResponse = (
  data: App.ApplicationForms.People.Data.Responses.PersonData
): EditPersonDetailsSchemaType & {
  id: string | null;
  availableReports: App.Equifax.Data.ProductData[];
  linkedIndividual?: App.ApplicationForms.People.Data.Responses.LinkedIndividualData;
} => {
  return {
    id: data.id,
    personalDetails: {
      middleName: data.personalDetails.middleName,
      firstName: data.personalDetails.firstName,
      lastName: data.personalDetails.lastName,
      otherFirstName: data.personalDetails.otherFirstName,
      otherMiddleName: data.personalDetails.otherMiddleName,
      otherLastName: data.personalDetails.otherLastName,
      knownByPreviousName: data.personalDetails.knownByPreviousName,
      isSoleTrader: data.personalDetails.isSoleTrader,
      // MUI datepicker breaks if the date is set to epoch (1970-01-01T00:00:00.000Z)
      // so we add 1 millisecond to ensure it is not set to epoch
      dateOfBirth: data.personalDetails.dateOfBirth
        ? new Date(new Date(data.personalDetails.dateOfBirth).getTime() + 1)
        : null,
      phone: data.personalDetails.phone,
      otherPhone: data.personalDetails.otherPhone,
      email: data.personalDetails.email,
      gender: data.personalDetails.gender,
      maritalStatus:
        data.personalDetails.maritalStatus === NodifiEnumValuesMaritalStatus.Single ||
        data.personalDetails.maritalStatus === NodifiEnumValuesMaritalStatus.DeFacto ||
        data.personalDetails.maritalStatus === NodifiEnumValuesMaritalStatus.Married
          ? data.personalDetails.maritalStatus
          : null,
    },
    dependants: {
      numberOfDependants: String(data.dependants.numberOfDependants ?? ''),
      ageOfDependants: data.dependants.ageOfDependants.map((age) => ({ age })),
    },
    citizenshipInformation: {
      primaryCountryOfCitizenship: data.citizenshipInformation.primaryCountryOfCitizenship,
      secondaryCountryOfCitizenship: data.citizenshipInformation.secondaryCountryOfCitizenship,
      visa: data.citizenshipInformation.visaType,
      visaExpiryDate: data.citizenshipInformation.visaExpiryDate
        ? new Date(data.citizenshipInformation.visaExpiryDate)
        : null,
    },
    idInformation: {
      driversLicence: {
        licenceNumber: data.idInformation.driversLicence.licenceNumber,
        expiryDate: data.idInformation.driversLicence.expiryDate
          ? new Date(data.idInformation.driversLicence.expiryDate)
          : null,
        state: data.idInformation.driversLicence.state,
        cardNumber: data.idInformation.driversLicence.cardNumber,
        hasDriversLicenseInformation: data.idInformation.driversLicence.hasDriversLicenseInformation,
      },
      medicare: {
        number: data.idInformation.medicare.number,
        cardPosition: data.idInformation.medicare.cardPosition,
        expiryDate: data.idInformation.medicare.expiryDate ? new Date(data.idInformation.medicare.expiryDate) : null,
        cardType: data.idInformation.medicare.cardType,
        hasMedicareInformation: data.idInformation.medicare.hasMedicareInformation,
      },
      passport: {
        number: data.idInformation.passport.number,
        countryOfIssue: data.idInformation.passport.countryOfIssue,
        issueDate: data.idInformation.passport.issueDate ? new Date(data.idInformation.passport.issueDate) : null,
        expiryDate: data.idInformation.passport.expiryDate ? new Date(data.idInformation.passport.expiryDate) : null,
        hasPassportInformation: data.idInformation.passport.hasPassportInformation,
      },
      proofOfAge: {
        number: data.idInformation.proofOfAge.number,
        state: data.idInformation.proofOfAge.state,
        hasProofOfAgeInformation: data.idInformation.proofOfAge.hasProofOfAgeInformation,
      },
    },
    creditInformation: {
      comprehensiveCreditScore: data.creditInformation.comprehensiveCreditScore,
      oneScore: data.creditInformation.oneScore,
      negativeDataScore: data.creditInformation.negativeDataScore,
      oneToOneScore: data.creditInformation.oneToOneScore,
      creditDefaults:
        data.creditInformation.creditDefaults === NodifiEnumValuesCreditStatus.NoInfringements ||
        data.creditInformation.creditDefaults === NodifiEnumValuesCreditStatus.PaidInfringements ||
        data.creditInformation.creditDefaults === NodifiEnumValuesCreditStatus.UnpaidInfringements
          ? data.creditInformation.creditDefaults
          : null,
      bankruptcyClaimed: data.creditInformation.bankruptcyClaimed,
      bankruptcyPart9: data.creditInformation.bankruptcyPart9,
      bankruptcyDeclaredDate: data.creditInformation.bankruptcyDeclaredDate
        ? new Date(data.creditInformation.bankruptcyDeclaredDate)
        : null,
      bankruptcyDischargedDate: data.creditInformation.bankruptcyDischargedDate
        ? new Date(data.creditInformation.bankruptcyDischargedDate)
        : null,
    },
    availableReports: data.availableReports,
    linkedIndividual: data.linkedIndividual ?? undefined,
  };
};

export const usePerson = (application?: string, person?: string, options?: { throwOnError: boolean }) => {
  if (!application || !person) {
    throw new Error('Application and person are required');
  }

  return useQuery({
    queryKey: queryKeys.applications.forms.people.show(application, person),
    queryFn: (): Promise<App.ApplicationForms.People.Data.Responses.PersonData> =>
      clientApi.get(`applications/${application}/forms/people/${person}`),
    enabled: !!application && !!person,
    select: transformResponse,
    ...options,
  });
};
