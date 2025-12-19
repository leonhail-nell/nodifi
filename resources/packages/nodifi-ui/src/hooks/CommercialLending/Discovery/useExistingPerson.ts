import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseExistingPeopleOptions {
  application?: string;
  excludeRootPeople?: boolean;
}

export const useExistingPeople = ({ application, excludeRootPeople = false }: UseExistingPeopleOptions) => {
  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people', { excludeRootPeople: excludeRootPeople }],
    queryFn: () =>
      clientApi.get(`applications/${application}/forms/role-tree/people`, {
        excludeRootPeople: excludeRootPeople ? 1 : 0,
      }),
    enabled: !!application,
  });
};
