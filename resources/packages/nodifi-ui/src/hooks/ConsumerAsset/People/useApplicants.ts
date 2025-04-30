import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

export const useApplicants = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: QueryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
        `applications/${application}/forms/people/applicants`
      ),
    enabled: !!application,
    ...options,
  });
};
