import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useBusinesses = (application?: string) => {
  return useQuery<App.ApplicationForms.Data.Responses.BusinessData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'businesses', 'attached'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/businesses/attached`),
  });
};
