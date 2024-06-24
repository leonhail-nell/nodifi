import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useReferences = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.ReferenceData[]>({
    queryKey: ['getReferences', application],
    queryFn: () => client.get(`references/${application}`),
    enabled: !!application,
  });
};
