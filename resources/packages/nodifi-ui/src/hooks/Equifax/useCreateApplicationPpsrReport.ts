import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CreateApplicationPpsrReportRequest {
  application?: string;
  searchMethod: string;
  collateralClass?: string;
  numberType?: string | null;
  validateVIN?: boolean;
  searchTerm: string;
}

export const useCreateApplicationPpsrReport = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEquifaxRunPPSRSearch'],
    mutationFn: (data: CreateApplicationPpsrReportRequest) => {
      return clientApi.post<App.Equifax.Data.Responses.PpsrEquifaxReportData, CreateApplicationPpsrReportRequest>(
        `equifax/${data.application}/reports/ppsr`,
        data
      );
    },
    onSuccess: (_, request) => {
      queryClient.invalidateQueries(['equifax', request.application, 'reports']);
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
