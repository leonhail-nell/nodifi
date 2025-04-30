import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface TerminateAgreementParams {
  id?: string;
}

export const useTerminateAgreement = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useTerminateAgreement'],
    mutationFn: (request: TerminateAgreementParams) => clientApi.put(`referral-hubs/owned/agreements/${request.id}`),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['referral-hubs', 'owned', 'agreements'] });
    },
  });
};
