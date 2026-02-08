import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { Paginator } from '../../types';

interface UseIntroducerOrganisationsProps {
  search?: string;
  enabled?: boolean;
}

export const useIntroducerOrganisations = ({ search, enabled = true }: UseIntroducerOrganisationsProps = {}) => {
  return useQuery<Paginator<App.Crm.Deals.Data.Responses.IntroducerOrganisationData>>({
    queryKey: ['introducer-organisations', search],
    queryFn: () =>
      clientApi.get('deals/introducer-organisations', {
        search,
        per_page: 20,
      }),
    enabled,
    placeholderData: keepPreviousData,
  });
};
