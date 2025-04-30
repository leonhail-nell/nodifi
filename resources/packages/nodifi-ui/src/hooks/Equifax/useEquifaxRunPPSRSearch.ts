import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface RunPPSRRequest {
  searchMethod: string;
  collateralClass?: string;
  numberType?: string | null;
  validateVIN?: boolean;
  searchTerm: string;
}

export const useEquifaxRunPPSRSearch = () => {
  return useMutation({
    mutationKey: ['useEquifaxRunPPSRSearch'],
    mutationFn: (data: RunPPSRRequest) => {
      return clientApi.post<App.Equifax.Data.EquifaxReportData, RunPPSRRequest>(`equifax/ppsr`, data);
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
