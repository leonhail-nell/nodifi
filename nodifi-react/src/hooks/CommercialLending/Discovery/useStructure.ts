import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useStructure = (application?: string, id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['getRoleTreeStructure', id],
    queryFn: () => client.get(`applications/${application}/roleTree/${id}`),
    enabled: !!id && !!application,
  });
};
