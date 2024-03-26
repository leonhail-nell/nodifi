import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useExistingPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['useExistingPeople', application],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/people`),
    enabled: !!application,
  });
};
