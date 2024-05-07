import { EquifaxReportRequestDetailsSchemaType } from '@/components';
import { EquifaxReportMethodEnum, TypeOfEquifaxReportMethodEnum } from '@/types';

export const filterReportRequestDetailsFields = (
  method: TypeOfEquifaxReportMethodEnum,
  requestDetails: EquifaxReportRequestDetailsSchemaType
) => {
  const {
    reportMethod,
    fileNumber,
    firstGivenName,
    familyName,
    otherGivenName,
    gender,
    driversLicenceNumber,
    dateOfBirth,
    employerName,
    currentAddress,
    previousAddress,
  } = requestDetails;

  return method === EquifaxReportMethodEnum.PersonalDetails
    ? {
        reportMethod,
        firstGivenName,
        familyName,
        otherGivenName,
        gender,
        driversLicenceNumber,
        dateOfBirth,
        employerName,
        currentAddress,
        previousAddress,
      }
    : {
        reportMethod,
        fileNumber,
      };
};
