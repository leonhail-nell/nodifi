import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { AxiosError } from 'axios';

export const useValidatePrivacyAndCreditGuide = (application?: string, person?: string | null) => {
  return useQuery<unknown, AxiosError<{ errors: Record<string, string[]> }>>({
    queryKey: ['applications', application, 'enablement', 'privacy-credit-guide', person],
    queryFn: () => clientApi.get(`applications/${application}/enablement/privacy-credit-guide/${person}/validate`),
    enabled: !!application && !!person,
  });
};
