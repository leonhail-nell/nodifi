import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useApplicants = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: queryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
        `applications/${application}/forms/people/applicants`
      ),
    enabled: !!application,
    ...options,
  });
};
