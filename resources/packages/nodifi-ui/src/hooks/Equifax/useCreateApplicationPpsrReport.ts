import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CreateApplicationPpsrReportRequest {
  application?: string;
  purchaseId?: string;
  collateralClass?: string;
  numberType?: string | null;
  searchTerm: string;
}

export const useCreateApplicationPpsrReport = () => {
  return useMutation({
    mutationKey: ['useEquifaxRunPPSRSearch'],
    mutationFn: ({ application, ...data }: CreateApplicationPpsrReportRequest) => {
      return clientApi.post<App.Equifax.Data.Responses.PpsrEquifaxReportData, CreateApplicationPpsrReportRequest>(
        `equifax/${application}/reports/ppsr`,
        data
      );
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
