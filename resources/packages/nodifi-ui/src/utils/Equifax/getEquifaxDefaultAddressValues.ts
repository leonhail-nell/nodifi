import { EquifaxAddressFieldFormSchemaType } from '@/schemas';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  TypeOfEquifaxEnumsAddressType,
} from '@nodifi/types';

export const getEquifaxDefaultAddressValues = (
  type: TypeOfEquifaxEnumsAddressType = EquifaxEnumsAddressType.Current
): EquifaxAddressFieldFormSchemaType => {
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
  };
};
