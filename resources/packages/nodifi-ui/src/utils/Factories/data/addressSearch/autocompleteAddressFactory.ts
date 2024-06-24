import { Factory as BaseFactory } from '@/utils/Factories';
import { faker, fakerEN_AU } from '@faker-js/faker';

class Factory extends BaseFactory<App.Google.Data.AutocompleteAddress> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      unitNumber: faker.string.numeric(2),
      streetNumber: faker.string.numeric(2),
      streetName: faker.location.street(),
      streetType: faker.helpers.arrayElement(['Street', 'Road', 'Avenue']),
      suburb: fakerEN_AU.location.city(),
      state: fakerEN_AU.location.state(),
      postcode: faker.string.numeric(4),
      country: 'Australia',
      countryCode: 'AU',
      fullAddress: faker.location.streetAddress(),
    };
  }

  public oneTwoThreeFakeStreet() {
    return this.afterCreate(() => ({
      id: faker.string.uuid(),
      unitNumber: '12',
      streetNumber: '123',
      streetName: 'Fake',
      streetType: 'Street',
      suburb: 'Adelaide',
      state: 'South Australia',
      postcode: '5000',
      country: 'Australia',
      countryCode: 'AU',
      fullAddress: '123 Fake Street, Adelaide, SA 5000',
    }));
  }

  public netley() {
    return this.afterCreate(() => ({
      id: faker.string.uuid(),
      unitNumber: '12',
      streetNumber: 'Level 1a/262',
      streetName: 'Marion',
      streetType: 'Road',
      suburb: 'Netley',
      state: 'South Australia',
      postcode: '5037',
      country: 'Australia',
      countryCode: 'AU',
      fullAddress: 'Level 1a/262 Marion Rd, Netley SA 5037',
    }));
  }
}

export const AutocompleteAddressFactory = new Factory();
