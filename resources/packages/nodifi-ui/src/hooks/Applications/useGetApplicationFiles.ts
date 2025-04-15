import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetApplicationFiles = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ApplicationFilesData>({
    queryKey: ['useGetApplicationFiles', application],
    queryFn: () => client.get(`applications/${application}/enablement/files`),
  });
};
