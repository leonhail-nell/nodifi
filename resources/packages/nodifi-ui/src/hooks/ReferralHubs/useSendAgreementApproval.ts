import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface SendAgreementApprovalRequest {
  referralHub?: string;
}

export const useSendAgreementApproval = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ referralHub }: SendAgreementApprovalRequest) =>
      clientApi.post(`referral-hubs/${referralHub}/agreement/send`, {}),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['referral-hubs'] });
    },
  });
};
