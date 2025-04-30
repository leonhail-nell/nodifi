import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useEntityStructureRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'commercial-asset', 'entity-structure'],
    queryFn: () => clientApi.get(`applications/${application}/forms/commercial-asset/entity-structure`),
    enabled: !!application,
    ...options,
  });
};
