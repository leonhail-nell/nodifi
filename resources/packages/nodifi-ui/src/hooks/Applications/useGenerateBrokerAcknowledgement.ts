import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

type GenerateBrokerAcknowledgementRequest = {
  application?: string;
  person?: string;
};

export const useGenerateBrokerAcknowledgement = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person }: GenerateBrokerAcknowledgementRequest) =>
      client.post<App.Enablement.Data.Responses.BrokerAcknowledgementData>(
        `applications/${application}/enablement/broker-acknowledgement/recipients/${person}/generate`
      ),
    onSuccess: (_, { application }) => {
      // Allow us to get the current document URL
      queryClient.resetQueries({
        queryKey: ['applications', application, 'enablement', 'broker-acknowledgement-recipients'],
      });
      // Refresh document statuses on the role tree for business and commercial applications
      queryClient.resetQueries({
        queryKey: ['applications', application, 'forms', 'role-tree'],
      });
      // Refresh document statuses on pills for individual applications
      queryClient.resetQueries({
        queryKey: ['applications', application, 'enablement', 'individual-details'],
      });
    },
  });
};
