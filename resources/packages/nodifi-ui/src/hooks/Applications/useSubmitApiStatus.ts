import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { SubmitApiStatusErrorResponseType } from '../../types';

export const useSubmitApiStatus = (application?: string, enabled: boolean = false) => {
  return useQuery<unknown, SubmitApiStatusErrorResponseType>({
    queryKey: ['applications', application, 'enablement', 'submit-api-status'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/submit-api-status`),
    enabled: !!application && enabled,
  });
};
