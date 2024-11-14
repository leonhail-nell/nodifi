import { useHttpClientContext } from '@/providers';
import { QueryKeys } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useApplicants = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: QueryKeys.applications.forms.people.applicants(application ?? ''),
    queryFn: () =>
      client.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
        `applications/${application}/forms/people/applicants`
      ),
    enabled: !!application,
    ...options,
  });
};
