import { TypeOfEquifaxEnumsFormRequestPermissionType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { useHttpClientContext } from '../../providers';
import { EquifaxAddressFieldFormSchemaType } from '../../schemas';
import { TypeOfEquifaxReportMethodEnum } from '../../types';

interface RunApplyReportResquest {
  accountTypeCode: string;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType;
  scorecardId: string[];
  reportMethod: TypeOfEquifaxReportMethodEnum;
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
  currentAddress?: EquifaxAddressFieldFormSchemaType;
  previousAddress?: EquifaxAddressFieldFormSchemaType;
}

export const useEquifaxApplyReport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useEquifaxApplyReport'],
    mutationFn: async (data: RunApplyReportResquest) => {
      return client.post<App.Equifax.Data.EquifaxReportData, RunApplyReportResquest>(`equifax/apply`, {
        ...data,
        dateOfBirth: data.dateOfBirth ? format(data.dateOfBirth, 'yyyy-MM-dd') : undefined,
        fileNumber: data.fileNumber,
      });
    },
  });
};
