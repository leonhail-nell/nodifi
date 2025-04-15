import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface RunPPSRRequest {
  searchMethod: string;
  collateralClass?: string;
  numberType?: string | null;
  validateVIN?: boolean;
  searchTerm: string;
}

export const useEquifaxRunPPSRSearch = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useEquifaxRunPPSRSearch'],
    mutationFn: (data: RunPPSRRequest) => {
      return client.post<App.Equifax.Data.EquifaxReportData, RunPPSRRequest>(`equifax/ppsr`, data);
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
