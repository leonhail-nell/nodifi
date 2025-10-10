import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  TypeOfEquifaxEnumsAddressType,
} from '@nodifi/types';

export const getEquifaxDefaultAddressValues = <T>(
  type: TypeOfEquifaxEnumsAddressType = EquifaxEnumsAddressType.Current
): T => {
  return {
    placeId: '',
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    countryCode: EquifaxEnumsFormRequestCountryCodeType.Australia,
    unitNumber: '',
    type,
    fullAddress: '',
  } as T;
};
