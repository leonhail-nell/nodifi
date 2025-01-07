import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@/types/enums';

export const applicationPath = (application?: App.Data.Applications.ApplicationData) => {
  if (application?.applicationType === NodifiEnumValuesApplicationType.CommercialLending) {
    return 'commercial-lending';
  }

  return application?.applicantType === NodifiEnumApplicantType.Person ? 'individual' : 'business';
};
