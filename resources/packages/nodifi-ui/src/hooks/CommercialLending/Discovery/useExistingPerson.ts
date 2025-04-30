import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useExistingPeople = (application?: string) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people'],
    queryFn: () => clientApi.get(`applications/${application}/forms/role-tree/people`),
    enabled: !!application,
  });
};
