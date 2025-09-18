import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import { useApplication } from './useApplication';

export const useApplicationType = () => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);

  return {
    isLoading,
    isIndividualForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === true,
    isIndividualNotForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === false,
    isBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Business && applicationData.isCommercial === true,
    isCommercial: applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialLending,
  };
};
