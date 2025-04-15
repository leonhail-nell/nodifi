import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useExistingPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['applications', application, 'forms', 'role-tree', 'people'],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/people`),
    enabled: !!application,
  });
};
