import { EquifaxAddressFieldFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { TypeOfEquifaxReportMethodEnum } from '@/types';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';

interface RunApplyReportResquest {
  accountTypeCode: string;
  scorecardId: string[];
  reportMethod: TypeOfEquifaxReportMethodEnum;
  consentAndReport: string[];
  enquiryAmount: string;
  fileNumber?: string;
  firstGivenName?: string;
  otherGivenName?: string;
  familyName?: string;
  gender?: string;
  driversLicenceNumber?: string;
  employerName?: string;
  dateOfBirth?: Date | string;
  currentAddress?: EquifaxAddressFieldFormSchemaType;
  previousAddress?: EquifaxAddressFieldFormSchemaType;
}

export const useEquifaxApplyReport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['applyEquifaxReport'],
    mutationFn: async (data: RunApplyReportResquest) => {
      return client.post<App.Equifax.Data.EquifaxReportData, RunApplyReportResquest>(`equifax/apply`, {
        ...data,
        dateOfBirth: data.dateOfBirth ? format(data.dateOfBirth, 'yyyy-MM-dd') : undefined,
        fileNumber: data.fileNumber ? data.fileNumber : undefined,
      });
    },
  });
};
