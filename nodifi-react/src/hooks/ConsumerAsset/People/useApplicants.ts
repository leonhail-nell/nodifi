import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicants = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>({
    queryKey: ['useApplicants', application],
    queryFn: () =>
      client.get<App.ApplicationForms.RoleTree.Data.Responses.NodeData[]>(
        `applications/${application}/forms/people/applicants`
      ),
    enabled: !!application,
    ...options,
  });
};
