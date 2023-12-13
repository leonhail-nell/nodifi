import { NodifiEnumKindsLoan, NodifiEnumKindsPurchase } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.KindData> {
  protected override definition() {
    const Kinds = {
      ...NodifiEnumKindsLoan,
      ...NodifiEnumKindsPurchase,
    };

    const [name, id] = faker.helpers.objectEntry(Kinds);

    return {
      id,
      name,
    };
  }
}

export const KindDataFactory = new Factory();
