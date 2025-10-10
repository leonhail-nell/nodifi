import { clientApi } from '@nodifi/client-api';
import { TypeOfEquifaxEnumsFormRequestPermissionType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

interface RunApplyReportResquest {
  accountTypeCode: string;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType;
  scorecardId: string[];
  reportMethod?: string | null;
  consentAndReport: string[];
  enquiryAmount: string;
  fileNumber?: string | null;
  firstGivenName?: string;
  otherGivenName?: string | null;
  familyName?: string;
  gender?: string | null;
  driversLicenceNumber?: string | null;
  employerName?: string | null;
  dateOfBirth?: Date | string;
  currentAddress?: Record<string, string | null>;
  previousAddress?: Record<string, string | null>;
}

export const useEquifaxApplyReport = () => {
  return useMutation({
    mutationKey: ['useEquifaxApplyReport'],
    mutationFn: async (data: RunApplyReportResquest) => {
      return clientApi.post<App.Equifax.Data.EquifaxReportData, RunApplyReportResquest>(`equifax/apply`, {
        ...data,
        dateOfBirth: data.dateOfBirth ? format(data.dateOfBirth, 'yyyy-MM-dd') : undefined,
        fileNumber: data.fileNumber,
      });
    },
  });
};
