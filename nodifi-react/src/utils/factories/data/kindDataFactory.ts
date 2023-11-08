import { NodifiEnumKindsLoan } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.KindData> {
  protected override definition() {
    const [name, id] = faker.helpers.objectEntry(NodifiEnumKindsLoan);

    return {
      id,
      name,
    };
  }
}

export const KindDataFactory = new Factory();
