import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CompanyFileCurrentRequest {
  acn: string;
}

export const useEquifaxRunCompanyFileCurrent = () => {
  return useMutation<App.Equifax.Data.EquifaxReportData, EquifaxEnableIntegrationErrorType, CompanyFileCurrentRequest>({
    mutationKey: ['useEquifaxRunCompanyFileCurrent'],
    mutationFn: (data) => clientApi.post(`equifax/company-file-current`, data),
  });
};
