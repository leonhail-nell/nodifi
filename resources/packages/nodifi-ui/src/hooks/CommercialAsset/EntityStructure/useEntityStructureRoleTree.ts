import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEntityStructureRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'entity-structure'],
    queryFn: () => client.get(`applications/${application}/forms/commercial-asset/entity-structure`),
    enabled: !!application,
    ...options,
  });
};
