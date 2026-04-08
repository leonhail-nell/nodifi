import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetPipelineSettlementIntroducerExpanded = ({
  lastMonth,
  introducerType,
  introducerGroupIds,
}: {
  lastMonth: boolean;
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
}) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineIntroducerExpandedData>({
    queryKey: [
      'crm-dashboard',
      'introducer',
      'pipeline',
      'settlements',
      'expanded',
      { lastMonth, introducerType, introducerGroupIds },
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/introducer/pipeline/settlements/expanded', {
        lastMonth: lastMonth ? 1 : 0,
        introducerType,
        introducerGroupIds,
      }),
    placeholderData: keepPreviousData,
  });
};
