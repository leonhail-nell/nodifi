import {
  EnumsPurchasesVendorType,
  NodifiEnumValuesCondition,
  TypeOfNodifiEnumBodyType,
  TypeOfNodifiEnumFuelType,
  TypeOfNodifiEnumTransmission,
  TypeOfNodifiEnumValuesState,
} from '@/types/enums';
import { KindDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';
import { SecurityParentKindData } from './securityParentKindDataFactory';

class Factory extends BaseFactory<App.Enablement.Data.Responses.SecurityIndexData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.string.uuid),
      kind: KindDataFactory.create(),
      parentKindId: SecurityParentKindData.create().id,
      description: faker.lorem.sentence(),
      displayName: faker.lorem.sentence(),
      condition: faker.helpers.objectValue(NodifiEnumValuesCondition),
      vendorKnown: false,
      vendorName: faker.company.name(),
      vendorPhone: faker.phone.number(),
      vendorEmail: faker.internet.email(),
      vendorType: faker.helpers.objectValue(EnumsPurchasesVendorType),
      vendorBusiness: faker.vehicle.manufacturer(),
      vendorAddress: faker.location.streetAddress(),
      vendorContactName: faker.company.name(),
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
      loanAmount: MoneyDataFactory.create(),
      vin: faker.vehicle.vin(),
      engineNumber: faker.vehicle.vin(),
      registrationNumber: faker.vehicle.vin(),
      registrationState: faker.location.state() as TypeOfNodifiEnumValuesState,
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
      bodyType: faker.vehicle.type() as TypeOfNodifiEnumBodyType,
      transmission: faker.vehicle.fuel() as TypeOfNodifiEnumTransmission,
      fuelType: faker.vehicle.fuel() as TypeOfNodifiEnumFuelType,
      serialNumber: faker.vehicle.vin(),
    };
  }
}

export const SecuritiesFactory = new Factory();
