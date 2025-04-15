import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetPrivacyAndCreditGuideRecipients = (
  application?: string,
  options?: { enabled?: boolean; useErrorBoundary?: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ContactInformationData[]>({
    queryKey: ['applications', application, 'enablement', 'privacy-policy-recipients'],
    queryFn: () => client.get(`applications/${application}/enablement/privacy-recipients`),
    staleTime: 0,
    ...options,
  });
};
