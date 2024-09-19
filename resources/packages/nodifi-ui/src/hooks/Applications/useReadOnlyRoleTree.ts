import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useReadOnlyRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['useReadOnlyRoleTree', application],
    queryFn: () => client.get(`applications/${application}/enablement/business-entities`),
    enabled: !!application,
    ...options,
  });
};
