import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CreateApplicationPpsrReportRequest {
  application?: string;
  purchaseId?: string;
  collateralClass?: string;
  numberType?: string | null;
  searchTerm: string;
}

export const useCreateApplicationPpsrReport = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEquifaxRunPPSRSearch'],
    mutationFn: ({ application, ...data }: CreateApplicationPpsrReportRequest) => {
      return clientApi.post<App.Equifax.Data.Responses.PpsrEquifaxReportData, CreateApplicationPpsrReportRequest>(
        `equifax/${application}/reports/ppsr`,
        data
      );
    },
    onSuccess: (_, request) => {
      queryClient.invalidateQueries({ queryKey: ['equifax', request.application, 'reports'] });
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
