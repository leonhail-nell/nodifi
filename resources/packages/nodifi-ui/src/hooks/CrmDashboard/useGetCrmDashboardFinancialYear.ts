import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetCrmDashboardFinancialYearProps {
  userIds?: string[];
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
  groupByIntroducer?: boolean;
  enabled?: boolean;
}

export const useGetCrmDashboardFinancialYear = ({
  userIds,
  introducerType,
  introducerGroupIds,
  groupByIntroducer,
  enabled = true,
}: UseGetCrmDashboardFinancialYearProps = {}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.FinancialYearReportData>({
    queryKey: [
      'crm-dashboard',
      'business',
      'financial-year',
      userIds,
      introducerType,
      introducerGroupIds,
      groupByIntroducer,
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/business/financial-year', {
        userIds,
        introducerType,
        introducerGroupIds,
        groupByIntroducer: groupByIntroducer ? 1 : 0,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
