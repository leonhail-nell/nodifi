import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type SendPrivacyAndCreditGuideRequest = {
  application?: string;
  person?: string;
};

export const useSendPrivacyAndCreditGuide = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person }: SendPrivacyAndCreditGuideRequest) =>
      client.post(`applications/${application}/enablement/send-privacy-policy/${person}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['useEnablementIndividualDetails', application]);
    },
  });
};
