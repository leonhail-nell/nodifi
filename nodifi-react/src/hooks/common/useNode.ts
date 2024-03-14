import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useNode = (node?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['getNode', node],
    queryFn: () => client.get(`nodes/${node}`),
    enabled: !!node,
  });
};
