import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePeople = (application?: string, options?: { useErrorBoundary: boolean; enabled?: boolean }) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people', 'attached'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/people/attached`),
    ...options,
  });
};
