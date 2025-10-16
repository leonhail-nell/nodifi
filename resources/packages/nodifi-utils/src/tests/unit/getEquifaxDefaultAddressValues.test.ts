import { describe, expect, it } from 'vitest';
import { getEquifaxDefaultAddressValues } from '../../getEquifaxDefaultAddressValues';

describe('getEquifaxDefaultAddressValues function', () => {
  it('should return the default values for equifax address component', () => {
    const data = getEquifaxDefaultAddressValues('C');
    expect(data).toEqual({
      placeId: '',
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      countryCode: 'AU',
      unitNumber: '',
      type: 'C',
      fullAddress: '',
    });
  });
});
