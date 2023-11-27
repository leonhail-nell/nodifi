import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.EntityStatus> {
  protected override definition() {
    return {
      entityStatusCode: 'Active',
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.helpers.arrayElement([faker.date.past({ years: 6 }).toString(), null]),
    };
  }
}

export const EntityStatusDataFactory = new Factory();
