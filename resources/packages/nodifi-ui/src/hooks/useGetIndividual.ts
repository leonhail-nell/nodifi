import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividual = (individual?: string, enabled?: boolean) => {
  return useQuery<App.Crm.Individuals.Data.Responses.IndividualData>({
    queryKey: ['individuals', individual],
    queryFn: () => clientApi.get(`individuals/${individual}`),
    enabled: !!individual && enabled,
  });
};
