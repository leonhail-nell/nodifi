import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardConversionRatesProps {
  userIds?: string[];
}

export const useGetCrmDashboardConversionRates = ({ userIds }: UseGetCrmDashboardConversionRatesProps = {}) => {
  return useQuery<App.Data.Charts.CategoricalData>({
    queryKey: ['crm-dashboard', 'business', 'conversion-rates', userIds],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/conversion-rates', {
        userIds,
      }),
    placeholderData: keepPreviousData,
  });
};
