import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePeople = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people', 'attached'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/people/attached`),
    ...options,
  });
};
