import { useHttpClientContext } from '@/providers';
import { EquifaxEnableIntegrationErrorType } from '@/types';
import { useMutation } from '@tanstack/react-query';

interface RunBeneficialOwnershipRequest {
  acn: string;
}

export const useEquifaxRunBeneficialOwnership = () => {
  const { client } = useHttpClientContext();

  return useMutation<
    App.Equifax.Data.EquifaxReportData,
    EquifaxEnableIntegrationErrorType,
    RunBeneficialOwnershipRequest
  >({
    mutationKey: ['useEquifaxRunBeneficialOwnership'],
    mutationFn: (data) => {
      return client.post(`equifax/beneficial-owner`, data);
    },
  });
};
