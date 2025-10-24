import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { LenderSubmissionDataWithResponseType } from '../../types';

export const useGetLenderSubmission = (
  application?: string,
  id?: string,
  enabled: boolean = true,
  options?: { useErrorBoundary?: boolean }
) => {
  return useQuery<LenderSubmissionDataWithResponseType>({
    queryKey: ['applications', application, 'enablement', 'lender-submissions', id],
    queryFn: () => clientApi.get(`applications/${application}/enablement/lender-submissions/${id}`),
    enabled: !!id && !!application && enabled,
    refetchInterval: 10000,
    ...options,
  });
};
