import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useNode = (application?: string, node?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['getNode', node],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/${node}`),
    enabled: !!node && !!application,
  });
};
