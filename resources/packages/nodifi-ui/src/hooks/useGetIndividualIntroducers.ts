import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualIntroducers = (individual?: string, options?: { throwOnError?: boolean }) => {
  return useQuery<App.Crm.Individuals.Data.Responses.IntroducersData>({
    queryKey: ['individuals', individual, 'introducers'],
    queryFn: () => clientApi.get(`individuals/${individual}/introducers`),
    enabled: !!individual,
    ...options,
  });
};
