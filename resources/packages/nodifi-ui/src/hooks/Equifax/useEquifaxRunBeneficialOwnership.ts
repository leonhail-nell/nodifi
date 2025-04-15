import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxEnableIntegrationErrorType } from '../../types';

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
