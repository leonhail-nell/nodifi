import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { fetchApplicationType } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface IndividualApplicationLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const individualApplicationLoader = async ({ queryClient, application }: IndividualApplicationLoaderProps) => {
  const { isIndividualForBusiness } = await fetchApplicationType({ queryClient, application });

  if (isIndividualForBusiness) {
    return redirect(paths.applications.application.individual.people.href(application));
  }

  return redirect(paths.applications.application.individual.preferencesAndPriorities.href(application));
};
