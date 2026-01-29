import { clientApi } from '@nodifi/client-api';
import {
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  TypeOfNodifiEnumValuesAppLoanType,
} from '@nodifi/types';
import { QueryClient } from '@tanstack/react-query';

interface ApplicationTypeProps {
  queryClient: QueryClient;
  application?: string;
}

export const fetchApplicationType = async ({ queryClient, application }: ApplicationTypeProps) => {
  const applicationData = await queryClient.fetchQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: TypeOfNodifiEnumValuesAppLoanType;
    }
  >({
    queryKey: ['applications', application, 'details'],
    queryFn: () => clientApi.get(`applications/${application}`),
    staleTime: 0, // Always refetch to ensure application views are logged
  });

  return {
    isIndividual: applicationData?.applicantType === NodifiEnumApplicantType.Person,
    isIndividualForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === true,
    isIndividualNotForBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Person && applicationData.isCommercial === false,
    isBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Business && applicationData.isCommercial === true,
    isCommercial: applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialLending,
  };
};
