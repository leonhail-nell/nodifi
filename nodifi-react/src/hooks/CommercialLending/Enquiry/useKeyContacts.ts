import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useKeyContacts = (application?: string, filter?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.RoleData[]>({
    queryKey: ['getKeyContacts', application, filter],
    queryFn: () => client.get(`applications/${application}/enquiry/key-contacts`),
  });
};
