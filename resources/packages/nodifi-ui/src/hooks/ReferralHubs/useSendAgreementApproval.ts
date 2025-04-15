import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

interface SendAgreementApprovalRequest {
  referralHub?: string;
}

export const useSendAgreementApproval = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ referralHub }: SendAgreementApprovalRequest) =>
      client.post(`referral-hubs/${referralHub}/agreement/send`, {}),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['referral-hubs'] });
    },
  });
};
