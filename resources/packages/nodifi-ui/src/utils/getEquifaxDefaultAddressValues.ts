import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  TypeOfEquifaxEnumsAddressType,
} from '@nodifi/types';
import { EquifaxAddressFieldFormSchemaType } from '../schemas';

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
