import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.Identifier> {
  protected override definition() {
    return {
      identifierValue: faker.number.int({ min: 10000004838 }).toString(),
      isCurrentIndicator: null,
      replacedIdentifierValue: null,
      replacedFrom: faker.date.past({ years: 10 }).toString(),
    };
  }
}

export const IdentifierDataFactory = new Factory();
