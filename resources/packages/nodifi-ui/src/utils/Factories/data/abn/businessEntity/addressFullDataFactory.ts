import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker, fakerEN_AU } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.AddressFull> {
  protected override definition() {
    return {
      addressLine1: faker.location.streetAddress(),
      addressLine2: faker.location.streetAddress(),
      suburb: fakerEN_AU.location.city(),
      countryName: 'Australia',
      stateCode: fakerEN_AU.location.state(),
      postcode: faker.number.int({ min: 1000 }).toString(),
    };
  }
}

export const AddressFullDataFactory = new Factory();
