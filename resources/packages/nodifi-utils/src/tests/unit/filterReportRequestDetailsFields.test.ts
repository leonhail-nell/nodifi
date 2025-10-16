import { EquifaxEnumsFormRequestCountryCodeType } from '@nodifi/types';
import { describe, expect, it } from 'vitest';
import { filterReportRequestDetailsFields } from '../../filterReportRequestDetailsFields';

const EquifaxReportMethodEnum = {
  PersonalDetails: 'Personal Details',
  FileNumber: 'File Number',
} as const;

describe('filterReportRequestDetailsFields function', () => {
  const data = {
    reportMethod: EquifaxReportMethodEnum.PersonalDetails,
    fileNumber: '12345',
    firstGivenName: 'John',
    familyName: 'Doe',
    otherGivenName: '',
    gender: 'M',
    driversLicenceNumber: '',
    dateOfBirth: undefined,
    employerName: '',
    currentAddress: {
      placeId: '',
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
      unitNumber: '',
      type: 'C',
      fullAddress: '',
    },
    previousAddress: {
      placeId: '',
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
      unitNumber: '',
      type: 'P',
      fullAddress: '',
    },
  };

  it('should return minimum data for file number', () => {
    const reportRequest = filterReportRequestDetailsFields(EquifaxReportMethodEnum.FileNumber, data);
    expect(reportRequest).toEqual({
      reportMethod: EquifaxReportMethodEnum.PersonalDetails,
      fileNumber: '12345',
    });
  });

  it('should return minimum data for personal details', () => {
    const reportRequest = filterReportRequestDetailsFields(EquifaxReportMethodEnum.PersonalDetails, data);

    expect(reportRequest).toEqual({
      reportMethod: EquifaxReportMethodEnum.PersonalDetails,
      firstGivenName: 'John',
      familyName: 'Doe',
      otherGivenName: '',
      gender: 'M',
      driversLicenceNumber: '',
      dateOfBirth: undefined,
      employerName: '',
      currentAddress: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
        unitNumber: '',
        type: 'C',
        fullAddress: '',
      },
      previousAddress: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
        unitNumber: '',
        type: 'P',
        fullAddress: '',
      },
    });
  });
});
