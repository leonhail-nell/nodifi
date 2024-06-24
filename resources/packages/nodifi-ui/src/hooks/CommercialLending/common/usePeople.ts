import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData[]>({
    queryKey: ['usePeople', application],
    queryFn: () => client.get(`applications/${application}/forms/role-tree/people/attached`),
  });
};
