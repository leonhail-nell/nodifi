import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetBrokerAcknowledgementRecipients = (
  application?: string,
  options?: { enabled?: boolean; useErrorBoundary?: boolean }
) => {
  return useQuery<App.Enablement.Data.Responses.ContactInformationData[]>({
    queryKey: ['applications', application, 'enablement', 'broker-acknowledgement-recipients'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/broker-acknowledgement/recipients`),
    staleTime: 0,
    ...options,
  });
};
