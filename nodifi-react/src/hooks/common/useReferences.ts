import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useReferences = (applicationGuid: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.ReferenceData[]>({
    queryKey: ['getReferences', applicationGuid],
    queryFn: () => client.get(`references/${applicationGuid}`),
  });
};
