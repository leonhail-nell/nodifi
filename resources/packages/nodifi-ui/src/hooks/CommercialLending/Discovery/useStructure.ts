import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useStructure = (application?: string, id?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'role-tree', id],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/${id}`),
    enabled: !!id && !!application,
    ...options,
  });
};
