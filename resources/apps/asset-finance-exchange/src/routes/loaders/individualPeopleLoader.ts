import { clientApi } from '@nodifi/client-api';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

interface IndividualPeopleLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const individualPeopleLoader = async ({ queryClient, application }: IndividualPeopleLoaderProps) => {
  const applicants = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: queryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/applicants`),
  });

  const firstApplicant = applicants.at(0);

  if (firstApplicant?.entity.id) {
    return redirect(
      paths.applications.application.individual.income.person.href(application, firstApplicant?.entity.id)
    );
  }

  return null;
};
