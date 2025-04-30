import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface RunBeneficialOwnershipRequest {
  acn: string;
}

export const useEquifaxRunBeneficialOwnership = () => {
  return useMutation<
    App.Equifax.Data.EquifaxReportData,
    EquifaxEnableIntegrationErrorType,
    RunBeneficialOwnershipRequest
  >({
    mutationKey: ['useEquifaxRunBeneficialOwnership'],
    mutationFn: (data) => {
      return clientApi.post(`equifax/beneficial-owner`, data);
    },
  });
};
