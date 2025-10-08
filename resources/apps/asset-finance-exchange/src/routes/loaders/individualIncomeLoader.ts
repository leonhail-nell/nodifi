import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router-dom';
import { paths } from '../paths';

interface IndividualIncomeLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const individualIncomeLoader = async ({ queryClient, application }: IndividualIncomeLoaderProps) => {
  const applicants = await queryClient.fetchQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: queryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () => clientApi.get(`applications/${application}/forms/people/applicants`),
  });

  if (applicants.length > 0 && applicants.at(0)?.entity.id) {
    return redirect(
      paths.applications.application.individual.income.person.href(application, applicants.at(0)?.entity.id)
    );
  }

  return null;
};
