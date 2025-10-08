import { clientApi } from '@nodifi/client-api';
import { NodifiEnumApplicantType } from '@nodifi/types';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

export interface ApplicationLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

const fetchApplicationType = async ({ queryClient, application }: ApplicationLoaderProps) => {
  const applicationData = await queryClient.fetchQuery<App.Data.Applications.ApplicationData>({
    queryKey: queryKeys.applications.show(application || ''),
    queryFn: () => clientApi.get(`applications/${application}`),
  });

  return {
    isIndividual: applicationData?.applicantType === NodifiEnumApplicantType.Person,
    isBusiness:
      applicationData?.applicantType === NodifiEnumApplicantType.Business && applicationData.isCommercial === true,
  };
};

export const applicationLoader = async ({ queryClient, application }: ApplicationLoaderProps) => {
  const { isIndividual, isBusiness } = await fetchApplicationType({ queryClient, application });

  if (!application) {
    throw new Error('Application parameter is required');
  }

  if (isIndividual) {
    return redirect(paths.applications.application.individual.href(application));
  }

  if (isBusiness) {
    return redirect(paths.applications.application.business.href(application));
  }

  throw new Error(`Unsupported application type for customer portal: ${application}`);
};
