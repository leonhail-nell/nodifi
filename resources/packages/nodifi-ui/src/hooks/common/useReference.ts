import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useReference = (application?: string, reference?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.ReferenceData>({
    queryKey: ['getReference', application, reference],
    queryFn: () => client.get(`references/${application}/${reference}`),
  });
};
