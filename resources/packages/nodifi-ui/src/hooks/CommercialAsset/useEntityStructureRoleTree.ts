import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useEntityStructureRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'entity-structure'],
    queryFn: () => client.get(`applications/${application}/forms/commercial-asset/entity-structure`),
    enabled: !!application,
    ...options,
  });
};
