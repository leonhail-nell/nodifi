import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualHome = (individual: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Crm.Individuals.Data.Responses.HomeData>({
    queryKey: ['individuals', individual, 'home'],
    queryFn: () => clientApi.get(`individuals/${individual}/home`),
    enabled: !!individual,
    ...options,
  });
};
