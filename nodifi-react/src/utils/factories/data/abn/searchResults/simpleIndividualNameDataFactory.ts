import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.Simple.IndividualName> {
  protected override definition() {
    return {
      fullName: faker.company.name(),
      givenName: faker.company.name(),
      otherGivenName: faker.company.name(),
      familyName: faker.company.name(),
      score: faker.number.int(3),
      isCurrentIndicator: null,
    };
  }
}

export const SimpleIndividualNameDataFactory = new Factory();
