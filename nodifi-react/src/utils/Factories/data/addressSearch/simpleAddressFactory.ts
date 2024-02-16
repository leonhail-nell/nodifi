import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Google.Data.SimpleAddress> {
  protected override definition() {
    return {
      placeId: faker.datatype.uuid(),
      description: faker.location.streetAddress(),
    };
  }

  public netley() {
    return this.afterCreate(() => ({
      placeId: faker.datatype.uuid(),
      description: 'Level 1a/262 Marion Rd, Netley SA 5037',
    }));
  }
}

export const SimpleAddressFactory = new Factory();
