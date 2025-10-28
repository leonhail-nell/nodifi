import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';

interface IndividualPeopleLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const individualPeopleLoader = async ({ queryClient, application }: IndividualPeopleLoaderProps) => {
  const applicants = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: queryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/applicants`),
  });

  if (applicants.length > 0 && applicants.at(0)?.entity.id) {
    return redirect(
      paths.applications.application.individual.people.person.href(application, applicants.at(0)?.entity.id)
    );
  }

  return redirect(paths.applications.application.individual.people.create.href(application));
};
