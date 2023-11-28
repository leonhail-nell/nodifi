import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.ServicingCalculator.LenderData> {
  protected override definition() {
    const money = faker.finance.amount({ min: -10000, max: 10000 });
    const surplus = {
      currency: `$${money}`,
      value: money,
    };

    return {
      lender: faker.string.fromCharacters(['AFS', 'Nodifi']),
      logo: faker.string.fromCharacters(['afs', 'nodifi']),
      serviceable: Boolean(parseInt(money) > 0),
      surplus,
    };
  }
}

export const LenderResultsDataFactory = new Factory();
