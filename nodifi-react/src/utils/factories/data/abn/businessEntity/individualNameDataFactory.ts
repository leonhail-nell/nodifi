import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.IndividualName> {
  protected override definition() {
    return {
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.helpers.arrayElement([faker.date.past({ years: 6 }).toString(), null]),
      fullName: faker.company.name(),
      givenName: faker.company.name(),
      otherGivenName: faker.company.name(),
      familyName: faker.company.name(),
    };
  }
}

export const IndividualNameDataFactory = new Factory();
