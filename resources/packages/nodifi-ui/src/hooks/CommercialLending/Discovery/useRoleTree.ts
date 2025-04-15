import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useRoleTree = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: ['applications', application, 'forms', 'role-tree'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree`),
    enabled: !!application,
    ...options,
  });
};
