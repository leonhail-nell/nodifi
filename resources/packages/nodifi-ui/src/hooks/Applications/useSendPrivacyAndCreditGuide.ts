import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type SendPrivacyAndCreditGuideRequest = {
  application?: string;
  person?: string;
};

export const useSendPrivacyAndCreditGuide = () => {
  return useMutation({
    mutationFn: ({ application, person }: SendPrivacyAndCreditGuideRequest) =>
      clientApi.post(`applications/${application}/enablement/send-privacy-policy/${person}`),
  });
};
