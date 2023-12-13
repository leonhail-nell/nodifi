import { NodifiEnumValuesCondition } from '@/types/enums';
import { KindDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.PurchaseData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      kind: KindDataFactory.create(),
      parentKindId: KindDataFactory.create().id,
      condition: faker.helpers.objectValue(NodifiEnumValuesCondition),
      vendorKnown: faker.word.words(),
      vendorName: faker.company.name(),
      vendorPhone: faker.phone.number(),
      vendorEmail: faker.internet.email(),
      nvic: faker.lorem.word(),
      yearOfManufacture: faker.datatype.number({
        min: 1990,
        max: 2021,
      }),
      make: faker.vehicle.manufacturer(),
      model: faker.vehicle.model(),
      variant: faker.vehicle.model(),
      purchasePrice: MoneyDataFactory.create(),
      cashDeposit: MoneyDataFactory.create(),
      tradeInAmount: MoneyDataFactory.create(),
      tradeInDescription: `${faker.vehicle.manufacturer()} ${faker.vehicle.model()}`,
      payoutAmount: MoneyDataFactory.create(),
      payoutTo: faker.lorem.word(),
      requiredLoanAmount: MoneyDataFactory.create(),
      vin: faker.vehicle.vin(),
      engineNumber: faker.vehicle.vin(),
      registrationNumber: faker.vehicle.vin(),
      registrationState: faker.address.state(),
      buildDate: faker.datatype
        .number({
          min: 1990,
          max: 2021,
        })
        .toString(),
      complianceDate: faker.date.past().toDateString(),
      colour: faker.color.human(),
      odometer: faker.datatype.number({
        min: 100,
        max: 100000,
      }),
      hin: faker.vehicle.vin(),
      hours: faker.datatype.number({
        min: 100,
        max: 100000,
      }),
      bodyType: faker.vehicle.type(),
      transmission: faker.vehicle.fuel(),
      fuelType: faker.vehicle.fuel(),
      serialNumber: faker.vehicle.vin(),
    };
  }
}

export const SecuritiesFactory = new Factory();
