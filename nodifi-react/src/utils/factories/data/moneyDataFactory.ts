import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.MoneyData> {
  protected override definition() {
    const money = faker.finance.amount();

    return {
      value: money,
      currency: `$${money}`,
    };
  }
}

export const MoneyDataFactory = new Factory();
