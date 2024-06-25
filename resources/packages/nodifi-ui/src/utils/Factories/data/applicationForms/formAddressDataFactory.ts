import { NodifiEnumValuesCountry, NodifiEnumValuesState } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker, fakerEN_AU } from '@faker-js/faker';

class Factory extends BaseFactory<App.ApplicationForms.Data.Responses.AddressData> {
  protected override definition() {
    return {
      id: faker.string.numeric(23),
      streetNumber: faker.string.numeric(2),
      streetName: faker.location.street(),
      streetType: faker.helpers.arrayElement(['Street', 'Road', 'Avenue']),
      suburb: fakerEN_AU.location.city(),
      state: faker.helpers.objectValue(NodifiEnumValuesState),
      postcode: faker.string.numeric(4),
      country: faker.helpers.objectValue(NodifiEnumValuesCountry),
      fullAddress: faker.location.streetAddress(),
      addressLine1: `${faker.location.streetAddress()}`,
      addressLine2: `${faker.location.city()}, ${faker.helpers.objectValue(NodifiEnumValuesState)}, ${faker.string.numeric(4)}`,
    };
  }

  public oneTwoThreeFakeStreet() {
    return this.afterCreate(() => ({
      id: '213123123123',
      streetNumber: '123',
      streetName: 'Fake',
      streetType: 'Street',
      suburb: 'Adelaide',
      state: 'South Australia',
      postcode: '5000',
      country: 'Australia',
      fullAddress: '123 Fake Street, Adelaide, SA 5000',
      addressLine1: '123 Fake Street',
      addressLine2: 'Adelaide, SA 5000',
    }));
  }

  public netley() {
    return this.afterCreate(() => ({
      id: '213123123123',
      streetNumber: 'Level 1A/262',
      streetName: 'Marion',
      streetType: 'Road',
      suburb: 'Netley',
      state: 'South Australia',
      postcode: '5037',
      country: 'Australia',
      fullAddress: 'Level 1A/262 Marion Rd, Netley SA 5037',
      addressLine1: 'Level 1A/262 Marion Road',
      addressLine2: 'Netley, SA 5037',
    }));
  }
}

export const FormAddressDataFactory = new Factory();
