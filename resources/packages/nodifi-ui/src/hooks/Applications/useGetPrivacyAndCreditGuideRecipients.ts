import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetPrivacyAndCreditGuideRecipients = (
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.PrivacyPolicyRecipientData[]>({
    queryKey: ['applications', application, 'enablement', 'privacy-policy-recipients'],
    queryFn: () => client.get(`applications/${application}/enablement/privacy-recipients`),
    enabled: !!application,
    ...options,
  });
};
