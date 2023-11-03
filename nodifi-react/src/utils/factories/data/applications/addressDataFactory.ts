import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker, fakerEN_AU } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.AddressData> {
  protected override definition() {
    return {
      streetNumber: faker.string.numeric(2),
      streetName: faker.location.street(),
      streetType: faker.helpers.arrayElement(['Street', 'Road', 'Avenue']),
      suburb: fakerEN_AU.location.city(),
      state: fakerEN_AU.location.state(),
      postcode: faker.string.numeric(4),
      country: 'Australia',
      full: faker.location.streetAddress(),
    };
  }

  public oneTwoThreeFakeStreet() {
    return this.afterCreate(() => ({
      streetNumber: '123',
      streetName: 'Fake',
      streetType: 'Street',
      suburb: 'Adelaide',
      state: 'South Australia',
      postcode: '5000',
      country: 'Australia',
      full: '123 Fake Street, Adelaide, SA 5000',
    }));
  }

  public netley() {
    return this.afterCreate(() => ({
      streetNumber: 'Level 1A/262',
      streetName: 'Marion',
      streetType: 'Road',
      suburb: 'Netley',
      state: 'South Australia',
      postcode: '5037',
      country: 'Australia',
      full: 'Level 1A/262 Marion Rd, Netley SA 5037',
    }));
  }
}

export const AddressDataFactory = new Factory();
