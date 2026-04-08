import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

interface UseGetPipelineNotSettledIntroducerExpandedProps {
  lastMonth: boolean;
  introducerType?: TypeOfCrmDashboardEnumsIntroducerFilterType;
  introducerGroupIds?: string[];
}

export const useGetPipelineNotSettledIntroducerExpanded = ({
  lastMonth,
  introducerType,
  introducerGroupIds,
}: UseGetPipelineNotSettledIntroducerExpandedProps) => {
  return useQuery<App.Crm.Dashboard.Data.Responses.PipelineIntroducerExpandedData>({
    queryKey: [
      'crm-dashboard',
      'introducer',
      'pipeline',
      'not-settled',
      'expanded',
      { lastMonth, introducerType, introducerGroupIds },
    ],
    queryFn: () =>
      clientApi.get('crm-dashboard/introducer/pipeline/not-settled/expanded', {
        lastMonth: lastMonth ? 1 : 0,
        introducerType,
        introducerGroupIds,
      }),
    placeholderData: keepPreviousData,
  });
};
