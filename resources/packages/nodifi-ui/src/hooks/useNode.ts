import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useNode = (application?: string, node?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'role-tree', node],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/${node}`),
    enabled: !!node && !!application,
    ...options,
  });
};
