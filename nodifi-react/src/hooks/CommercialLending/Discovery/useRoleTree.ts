import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useRoleTree = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData>({
    queryKey: ['useRoleTree', application],
    queryFn: () => client.get(`applications/${application}/forms/role-tree`),
    enabled: !!application,
  });
};
