import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetLenderSpecificData = (application?: string, enabled?: boolean) => {
  return useQuery<App.Enablement.DirectIntegrations.Data.Responses.LenderSpecificData>({
    queryKey: ['applications', application, 'enablement', 'direct-integrations', 'lender-specific-data'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/direct-integrations/lender-specific-data`),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
    throwOnError: true,
  });
};
