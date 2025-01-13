import { ApplicationPath } from '@/constants';
import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@/types/enums';

export const resolveApplicationPath = (application?: App.Data.Applications.ApplicationData) => {
  if (application?.applicationType === NodifiEnumValuesApplicationType.CommercialLending) {
    return ApplicationPath.commercialLending;
  }

  return application?.applicantType === NodifiEnumApplicantType.Person
    ? ApplicationPath.individual
    : ApplicationPath.business;
};
