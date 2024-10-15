import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationFiles = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ApplicationFilesData>({
    queryKey: ['useGetApplicationFiles', application],
    queryFn: () => client.get(`applications/${application}/enablement/files`),
  });
};
