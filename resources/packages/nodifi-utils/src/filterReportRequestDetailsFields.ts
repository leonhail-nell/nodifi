type ReportRequestFields = {
  reportMethod?: string | null;
  fileNumber?: string | null;
  firstGivenName?: string;
  familyName?: string;
  otherGivenName?: string | null;
  gender?: string | null;
  driversLicenceNumber?: string | null;
  dateOfBirth?: string | Date;
  employerName?: string | null;
  currentAddress?: Record<string, string | null>;
  previousAddress?: Record<string, string | null>;
};

export const filterReportRequestDetailsFields = <T extends ReportRequestFields>(method: string, requestDetails: T) => {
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

  return method === 'Personal Details'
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
