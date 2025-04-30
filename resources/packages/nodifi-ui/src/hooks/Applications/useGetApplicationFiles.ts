import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetApplicationFiles = (application?: string) => {
  return useQuery<App.Enablement.Data.Responses.ApplicationFilesData>({
    queryKey: ['useGetApplicationFiles', application],
    queryFn: () => clientApi.get(`applications/${application}/enablement/files`),
  });
};
