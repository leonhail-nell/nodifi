import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.IdentifierSummary> {
  protected override definition() {
    return {
      identifierValue: faker.number.int({ min: 10000004838 }).toString(),
      identifierStatus: faker.helpers.arrayElement(['Active', 'Registered', 'Cancelled']),
    };
  }
}

export const IdentifierSummaryDataFactory = new Factory();
