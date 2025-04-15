import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const usePeople = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people', 'attached'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/people/attached`),
    ...options,
  });
};
