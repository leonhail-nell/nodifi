import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: ['applications', application, 'forms', 'role-tree'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree`),
    enabled: !!application,
    ...options,
  });
};
