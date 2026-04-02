import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineNotSettledIntroducerAggregates = ({
  lastMonth,
  introducerType,
  introducerGroupIds,
  enabled = true,
}: {
  lastMonth: boolean;
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
  enabled?: boolean;
}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineIntroducerAggregatedRowData[]>({
    queryKey: [
      'crm-dashboard',
      'introducer',
      'pipeline',
      'not-settled',
      { lastMonth, introducerType, introducerGroupIds },
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/introducer/pipeline/not-settled', {
        lastMonth: lastMonth ? 1 : 0,
        introducerType,
        introducerGroupIds,
      }),
    placeholderData: keepPreviousData,
    enabled,
  });
};
