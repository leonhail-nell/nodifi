import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useKeyContact = (application?: string, id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.RoleData>({
    queryKey: ['getKeyContact', application, id],
    queryFn: () => client.get(`applications/${application}/enquiry/key-contacts/${id}`),
  });
};
