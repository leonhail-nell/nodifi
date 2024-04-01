import { EquifaxAddressFieldFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { TypeOfEquifaxReportMethodEnum } from '@/types';
import { useMutation } from '@tanstack/react-query';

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
  dateOfBirth?: Date;
  currentAddress?: EquifaxAddressFieldFormSchemaType;
  previousAddress?: EquifaxAddressFieldFormSchemaType;
}

export const useEquifaxApplyReport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['applyEquifaxReport'],
    mutationFn: async (data: RunApplyReportResquest) =>
      client.post<App.Equifax.Data.EquifaxReportData, RunApplyReportResquest>(`equifax/apply`, data),
  });
};
