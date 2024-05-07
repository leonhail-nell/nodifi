import { EquifaxAddressFieldFormSchemaType } from '@/components';
import {
  EquifaxEnumsAddressType,
  EquifaxEnumsFormRequestCountryCodeType,
  TypeOfEquifaxEnumsAddressType,
} from '@/types/enums';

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
