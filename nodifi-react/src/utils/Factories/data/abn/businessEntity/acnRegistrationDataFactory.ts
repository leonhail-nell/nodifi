import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.Registration> {
  protected override definition() {
    return {
      status: 'Active',
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.helpers.arrayElement([faker.date.past({ years: 6 }).toString(), null]),
    };
  }
}

export const AcnRegistrationDataFactory = new Factory();
