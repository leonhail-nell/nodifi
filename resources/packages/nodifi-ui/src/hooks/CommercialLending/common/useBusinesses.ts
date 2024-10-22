import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useBusinesses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'businesses', 'attached'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/businesses/attached`),
  });
};
