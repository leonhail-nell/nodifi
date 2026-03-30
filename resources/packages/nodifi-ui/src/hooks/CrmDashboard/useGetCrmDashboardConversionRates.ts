import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardConversionRatesProps {
  userIds?: string[];
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
  enabled?: boolean;
}

export const useGetCrmDashboardConversionRates = ({
  userIds,
  introducerType,
  introducerGroupIds,
  enabled = true,
}: UseGetCrmDashboardConversionRatesProps = {}) => {
  return useQuery<App.Data.Charts.CategoricalData>({
    queryKey: ['crm-dashboard', 'business', 'conversion-rates', userIds, introducerType, introducerGroupIds],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/conversion-rates', {
        userIds,
        introducerType,
        introducerGroupIds,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
