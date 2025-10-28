import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { fetchApplicationType } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

export interface ApplicationLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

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
