import { KeyOfNodifiEnumKindsPurchase, NodifiEnumKindsPurchase } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.KindData> {
  protected override definition() {
    const Kinds = Object.keys(NodifiEnumKindsPurchase)
      .filter((value) =>
        [
          'MotorVehicle',
          'AgricultralMachinery',
          'HeavyVehicles',
          'YellowGoods',
          'OtherEquipment',
          'LeisureGoods',
        ].includes(value)
      )
      .reduce((obj, key) => {
        obj = {
          ...obj,
          [key]: NodifiEnumKindsPurchase[key as KeyOfNodifiEnumKindsPurchase],
        };

        return obj;
      }, {});

    const [name, id] = faker.helpers.objectEntry(Kinds);

    return {
      id,
      name,
    };
  }
}

export const SecurityParentKindData = new Factory();
