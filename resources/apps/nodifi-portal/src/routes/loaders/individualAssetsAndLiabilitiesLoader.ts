import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

interface IndividualAssetsAndLiabilitiesLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const individualAssetsAndLiabilitiesLoader = async ({
  queryClient,
  application,
}: IndividualAssetsAndLiabilitiesLoaderProps) => {
  const applicants = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: queryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/applicants`),
  });

  if (applicants.length > 1) {
    return redirect(paths.applications.application.individual.assetsAndLiabilities.household.href(application));
  }

  return redirect(
    paths.applications.application.individual.assetsAndLiabilities.person.href(application, applicants.at(0)?.entity.id)
  );
};
