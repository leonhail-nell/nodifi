import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardFinancialYearProps {
  userIds?: string[];
}

export const useGetCrmDashboardFinancialYear = ({ userIds }: UseGetCrmDashboardFinancialYearProps = {}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.FinancialYearReportData>({
    queryKey: ['crm-dashboard', 'business', 'financial-year', userIds],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/financial-year', {
        userIds,
      }),
    placeholderData: keepPreviousData,
  });
};
