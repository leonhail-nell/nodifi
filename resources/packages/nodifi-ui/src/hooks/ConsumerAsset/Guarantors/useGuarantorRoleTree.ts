import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGuarantorRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'guarantors'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/guarantor`),
    enabled: !!application,
    ...options,
  });
};
