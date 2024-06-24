import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.OrganisationName> {
  protected override definition() {
    return {
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.helpers.arrayElement([faker.date.past({ years: 6 }).toString(), null]),
      effectiveToBlank: null,
      organisationName: faker.company.name(),
    };
  }
}

export const OrganisationNameDataFactory = new Factory();
