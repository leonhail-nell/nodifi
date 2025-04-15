import {
  TypeOfEquifaxEnumsFormRequestPermissionType,
  TypeOfEquifaxEnumsFormRequestScoreSeekerReportType,
} from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { useHttpClientContext } from '../../providers';
import { EquifaxAddressFieldFormSchemaType } from '../../schemas';
import { TypeOfEquifaxReportMethodEnum } from '../../types';

interface RunScoreSeekerRequest {
  reportType: TypeOfEquifaxEnumsFormRequestScoreSeekerReportType;
  accountTypeCode: string;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType;
  scorecardId: string[];
  reportMethod: TypeOfEquifaxReportMethodEnum;
  enquiryAmount: string;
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

export const useEquifaxRunScoreSeeker = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useEquifaxRunScoreSeeker'],
    mutationFn: async (data: RunScoreSeekerRequest) => {
      return client.post<App.Equifax.Data.EquifaxReportData, RunScoreSeekerRequest>(`equifax/score-seeker`, {
        ...data,
        dateOfBirth: data.dateOfBirth ? format(data.dateOfBirth, 'yyyy-MM-dd') : undefined,
      });
    },
  });
};
