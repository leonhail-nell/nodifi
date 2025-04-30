import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetPrivacyAndCreditGuideRecipients = (
  application?: string,
  options?: { enabled?: boolean; useErrorBoundary?: boolean }
) => {
  return useQuery<App.Enablement.Data.Responses.ContactInformationData[]>({
    queryKey: ['applications', application, 'enablement', 'privacy-policy-recipients'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/privacy-recipients`),
    staleTime: 0,
    ...options,
  });
};
