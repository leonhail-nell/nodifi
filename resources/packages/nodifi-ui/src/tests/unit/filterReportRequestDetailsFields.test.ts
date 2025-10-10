import { EquifaxEnumsFormRequestCountryCodeType } from '@nodifi/types';
import { filterReportRequestDetailsFields } from '@nodifi/utils';
import { describe, expect, it } from 'vitest';
import { EquifaxReportRequestDetailsSchemaType } from '../../schemas';
import { EquifaxReportMethodEnum } from '../../types';

describe('filterReportRequestDetailsFields function', () => {
  const data: EquifaxReportRequestDetailsSchemaType = {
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
