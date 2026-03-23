import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface SendAgreementApprovalRequest {
  referralHub?: string;
}

export const useSendAgreementApproval = () => {
  return useMutation({
    mutationFn: ({ referralHub }: SendAgreementApprovalRequest) =>
      clientApi.post(`referral-hubs/${referralHub}/agreement/send`, {}),
  });
};
