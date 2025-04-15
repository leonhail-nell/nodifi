import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CompanyFileCurrentRequest {
  acn: string;
}

export const useEquifaxRunCompanyFileCurrent = () => {
  const { client } = useHttpClientContext();

  return useMutation<App.Equifax.Data.EquifaxReportData, EquifaxEnableIntegrationErrorType, CompanyFileCurrentRequest>({
    mutationKey: ['useEquifaxRunCompanyFileCurrent'],
    mutationFn: (data) => client.post(`equifax/company-file-current`, data),
  });
};
