import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useExistingBusinesses = (application?: string, partId?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'businesses'],
    queryFn: () =>
      client.get(`applications/${application}/forms/role-tree/businesses`, {
        parentPartId: partId,
      }),
    enabled: !!application,
  });
};
