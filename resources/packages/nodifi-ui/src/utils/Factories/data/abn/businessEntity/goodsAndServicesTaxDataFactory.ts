import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.GoodsAndServicesTax> {
  protected override definition() {
    return {
      effectiveFrom: faker.date.past({ years: 10 }).toString(),
      effectiveTo: faker.date.past({ years: 6 }).toString(),
    };
  }
}

export const GoodsAndServicesTaxDataFactory = new Factory();
