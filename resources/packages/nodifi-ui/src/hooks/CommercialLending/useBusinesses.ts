import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useBusinesses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.BusinessData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'businesses', 'attached'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/businesses/attached`),
  });
};
