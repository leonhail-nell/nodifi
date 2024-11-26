import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@/types/enums';

export const useApplicationType = (application?: App.Data.Applications.ApplicationData) => {
  return {
    isIndividualForBusiness:
      application?.applicantType === NodifiEnumApplicantType.Person && application.isCommercial === true,
    isIndividualNotForBusiness:
      application?.applicantType === NodifiEnumApplicantType.Person && application.isCommercial === false,
    isBusiness: application?.applicantType === NodifiEnumApplicantType.Business && application.isCommercial === true,
    isCommercialLending: application?.applicationType === NodifiEnumValuesApplicationType.CommercialLending,
  };
};
