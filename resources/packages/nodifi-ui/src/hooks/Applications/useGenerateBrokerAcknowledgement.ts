import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type GenerateBrokerAcknowledgementRequest = {
  application?: string;
  person?: string;
};

export const useGenerateBrokerAcknowledgement = () => {
  return useMutation({
    mutationFn: ({ application, person }: GenerateBrokerAcknowledgementRequest) =>
      clientApi.post<App.Enablement.Data.Responses.BrokerAcknowledgementData>(
        `applications/${application}/enablement/broker-acknowledgement/recipients/${person}/generate`
      ),
  });
};
