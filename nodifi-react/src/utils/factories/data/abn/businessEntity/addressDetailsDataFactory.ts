import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker, fakerEN_AU } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.AddressDetails> {
  protected override definition() {
    return {
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.date.past({ years: 6 }).toString(),
      stateCode: fakerEN_AU.location.state(),
      postcode: faker.number.int({ max: 1999, min: 1000 }).toString(),
    };
  }
}

export const AddressDetailsDataFactory = new Factory();
