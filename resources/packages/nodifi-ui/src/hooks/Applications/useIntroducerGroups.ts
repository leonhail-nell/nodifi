import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseIntroducerGroupsProps {
  search?: string;
  enabled?: boolean;
}

export const useIntroducerGroups = ({ search, enabled = true }: UseIntroducerGroupsProps = {}) => {
  return useQuery<App.Crm.Deals.Data.Responses.IntroducerGroupData[]>({
    queryKey: ['deals', 'introducer-groups', search],
    queryFn: () =>
      clientApi.get('deals/introducer-groups', {
        search,
        per_page: 20,
      }),
    enabled,
    placeholderData: keepPreviousData,
  });
};
