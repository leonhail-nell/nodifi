import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxCheck = (id?: string, enabled: boolean = false) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useEquifaxCheck'],
    queryFn: () => client.get<App.Data.Groups.GroupData, unknown>(`equifax/group/${id}/check`),
    enabled: !!id && !!enabled,
  });
};
