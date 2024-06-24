import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.Simple.Address> {
  protected override definition() {
    return {
      isCurrentIndicator: null,
      stateCode: faker.helpers.arrayElement(['NSW', 'VIC', 'QLD', 'WA', 'SA', 'TAS', 'ACT']),
      postcode: faker.number.int({ min: 1000 }).toString(),
    };
  }
}

export const SimpleAddressDataFactory = new Factory();
