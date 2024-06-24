import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.Simple.OrganisationName> {
  protected override definition() {
    return {
      organisationName: faker.company.name(),
      score: faker.number.int(3),
      isCurrentIndicator: null,
    };
  }
}

export const SimpleOrganisationNameDataFactory = new Factory();
