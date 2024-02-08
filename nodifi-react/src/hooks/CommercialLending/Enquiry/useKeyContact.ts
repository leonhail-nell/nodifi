import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useKeyContact = (applicationGuid?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.RoleData[]>({
    queryKey: ['getKeyContacts', applicationGuid],
    queryFn: () => client.get(`key-contacts`),
  });
};
