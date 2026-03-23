import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface TerminateAgreementParams {
  id?: string;
}

export const useTerminateAgreement = () => {
  return useMutation({
    mutationKey: ['useTerminateAgreement'],
    mutationFn: (request: TerminateAgreementParams) => clientApi.put(`referral-hubs/owned/agreements/${request.id}`),
  });
};
