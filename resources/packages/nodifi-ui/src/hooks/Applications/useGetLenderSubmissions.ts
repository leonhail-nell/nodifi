import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { LenderSubmissionDataWithResponseType } from '../../types';

export const useGetLenderSubmissions = (application?: string, enabled: boolean = true) => {
  return useQuery<LenderSubmissionDataWithResponseType[]>({
    queryKey: ['applications', application, 'enablement', 'lender-submissions'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/lender-submissions`),
    enabled: !!application && enabled,
    refetchInterval: 10000,
  });
};
