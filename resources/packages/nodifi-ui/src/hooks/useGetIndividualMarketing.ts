import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualMarketing = (individual?: string) => {
  return useQuery<App.Crm.Individuals.Data.Responses.MarketingData>({
    queryKey: ['individuals', individual, 'marketing'],
    queryFn: () => clientApi.get(`individuals/${individual}/marketing`),
    enabled: !!individual,
  });
};
