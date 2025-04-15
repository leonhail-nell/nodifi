import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetBrokerAcknowledgementRecipients = (
  application?: string,
  options?: { enabled?: boolean; useErrorBoundary?: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.ContactInformationData[]>({
    queryKey: ['applications', application, 'enablement', 'broker-acknowledgement-recipients'],
    queryFn: () => client.get(`applications/${application}/enablement/broker-acknowledgement/recipients`),
    staleTime: 0,
    ...options,
  });
};
