import { AddressFieldFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { TypeOfEquifaxReportMethodEnum } from '@/types';
import {
  TypeOfEquifaxEnumsFormRequestPermissionType,
  TypeOfEquifaxEnumsFormRequestScoreSeekerReportType,
} from '@/types/enums';
import { useMutation } from '@tanstack/react-query';

interface RunScoreSeekerResponse {
  reportType: TypeOfEquifaxEnumsFormRequestScoreSeekerReportType;
  accountType: string;
  permissionType: TypeOfEquifaxEnumsFormRequestPermissionType;
  scorecardIds: string[];
  reportMethod: TypeOfEquifaxReportMethodEnum;
  amountRequired: string;
  firstname: string;
  middlename: string;
  lastname: string;
  gender: string;
  driversLicenseNumber: string;
  employer: string;
  dateOfBirth?: Date;
  currentAddress?: AddressFieldFormSchemaType;
  previousAddress?: AddressFieldFormSchemaType;
}

type RunScoreSeekerRequest = App.Equifax.Data.EquifaxReportData & {
  id: string;
};

export const useEquifaxRunScoreSeeker = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['createEquifaxCreateScoreSeeker'],
    mutationFn: async (data: RunScoreSeekerResponse) =>
      client.post<RunScoreSeekerRequest, RunScoreSeekerResponse>(`equifax/score-seeker`, data),
  });
};
