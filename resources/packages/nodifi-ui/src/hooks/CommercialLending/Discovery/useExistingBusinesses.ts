import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseExistingBusinessesOptions {
  application?: string;
  partId?: string;
  excludeRootBusinesses?: boolean;
}

export const useExistingBusinesses = ({
  application,
  partId,
  excludeRootBusinesses = false,
}: UseExistingBusinessesOptions) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[]>({
    queryKey: [
      'applications',
      application,
      'forms',
      'role-tree',
      'businesses',
      partId,
      { excludeRootBusinesses: excludeRootBusinesses },
    ],
    queryFn: () =>
      clientApi.get(`applications/${application}/forms/role-tree/businesses`, {
        parentPartId: partId,
        excludeRootBusinesses: excludeRootBusinesses ? 1 : 0,
      }),
    enabled: !!application,
  });
};
