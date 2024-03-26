import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useExistingBusinesses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData[]>({
    queryKey: ['useExistingBusinesses', application],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/businesses`),
    enabled: !!application,
  });
};
