import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetAvailableMarketingTags = ({ filter, enabled = true }: { filter?: string; enabled?: boolean }) => {
  return useQuery<App.Crm.Data.Responses.MarketingTagData[]>({
    queryKey: ['individuals', 'marketing', 'tags', filter],
    queryFn: () =>
      clientApi.get(`individuals/marketing/tags`, {
        search: filter,
      }),
    enabled: enabled,
    placeholderData: keepPreviousData,
  });
};
