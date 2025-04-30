import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useExistingBusinesses = (application?: string, partId?: string) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'businesses'],
    queryFn: () =>
      clientApi.get(`applications/${application}/forms/role-tree/businesses`, {
        parentPartId: partId,
      }),
    enabled: !!application,
  });
};
