import { EquifaxAddressFieldFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { TypeOfEquifaxReportMethodEnum } from '@/types';
import {
  TypeOfEquifaxEnumsFormRequestPermissionType,
  TypeOfEquifaxEnumsFormRequestScoreSeekerReportType,
} from '@/types/enums';
import { useMutation } from '@tanstack/react-query';

interface RunScoreSeekerResponse {
  reportType: TypeOfEquifaxEnumsFormRequestScoreSeekerReportType;
  accountTypeCode: string;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType;
  scorecardId: string[];
  reportMethod: TypeOfEquifaxReportMethodEnum;
  enquiryAmount: string;
  firstGivenName: string;
  otherGivenName: string;
  familyName: string;
  gender: string;
  driversLicenceNumber: string;
  employerName: string;
  dateOfBirth?: Date;
  currentAddress?: EquifaxAddressFieldFormSchemaType;
  previousAddress?: EquifaxAddressFieldFormSchemaType;
}

export const useEquifaxRunScoreSeeker = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['createEquifaxCreateScoreSeeker'],
    mutationFn: async (data: RunScoreSeekerResponse) =>
      client.post<App.Equifax.Data.EquifaxReportData, RunScoreSeekerResponse>(`equifax/score-seeker`, data),
  });
};
