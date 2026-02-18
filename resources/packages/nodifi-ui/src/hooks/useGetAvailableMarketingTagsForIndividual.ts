import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetAvailableMarketingTagsForIndividual = ({
  individual,
  filter,
}: {
  individual?: string;
  filter?: string;
}) => {
  return useQuery<App.Crm.Data.Responses.MarketingTagData[]>({
    queryKey: ['individuals', individual, 'marketing', 'tags', filter],
    queryFn: () =>
      clientApi.get(`individuals/${individual}/marketing/tags`, {
        search: filter,
      }),
    enabled: !!individual,
    placeholderData: keepPreviousData,
  });
};
