import { clientApi } from '@nodifi/client-api';
import { TypeOfEquifaxEnumsFormRequestPermissionType, TypeOfNodifiEnumValuesGender } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { EquifaxEnableIntegrationErrorType } from '../../types';

interface CreateApplicationApplyReportRequest {
  application?: string;
  personId?: string;
  fileNumber: string;
  firstName: string;
  middleName: string;
  lastName: string;
  dateOfBirth: string;
  gender: TypeOfNodifiEnumValuesGender | null;
  scorecardId: Array<string>;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType | null;
  creditFileConsent: boolean;
  consumerCommercialConsent?: boolean;
}

export const useCreateApplicationApplyReport = () => {
  return useMutation({
    mutationKey: ['useCreateApplicationApplyReport'],
    mutationFn: ({ application, ...data }: CreateApplicationApplyReportRequest) => {
      return clientApi.post<App.Equifax.Data.Responses.ApplyEquifaxReportData, CreateApplicationApplyReportRequest>(
        `equifax/${application}/reports/apply`,
        data
      );
    },
    onError: (error: EquifaxEnableIntegrationErrorType) => error,
  });
};
