import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAddresses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.People.Data.Responses.OccupancyData[]>({
    queryKey: ['useAddresses', application],
    queryFn: () => client.get(`applications/${application}/forms/people/addresses`),
    enabled: !!application,
  });
};
