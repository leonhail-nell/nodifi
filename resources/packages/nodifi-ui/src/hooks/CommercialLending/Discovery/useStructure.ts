import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useStructure = (application?: string, id?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.NodeData>({
    queryKey: ['applications', application, 'forms', 'role-tree', id],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/${id}`),
    enabled: !!id && !!application,
    ...options,
  });
};
