import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
