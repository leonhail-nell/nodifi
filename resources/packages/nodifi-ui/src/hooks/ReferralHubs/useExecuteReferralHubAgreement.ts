import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface ExecuteReferralHubAgreementRequest {
  referralHub?: string;
}

export const useExecuteReferralHubAgreement = () => {
  return useMutation({
    mutationFn: ({ referralHub }: ExecuteReferralHubAgreementRequest) =>
      clientApi.post(`referral-hubs/${referralHub}/agreement/execute`),
  });
};
