import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@nodifi/types';
import { useParams } from 'react-router';
import { useApplication } from './useApplication';

export const useApplicationType = () => {
  const { application } = useParams();
  const { data: applicationData, isPending } = useApplication(application);

  return {
    isLoading: isPending,
    isIndividualForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person &&
      applicationData.isCommercial === true &&
      applicationData?.applicationType !== NodifiEnumValuesApplicationType.CommercialLending,
    isIndividualNotForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === false,
    isBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Business &&
      applicationData.isCommercial === true &&
      applicationData?.applicationType !== NodifiEnumValuesApplicationType.CommercialLending,
    isCommercial: applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialLending,
  };
};
