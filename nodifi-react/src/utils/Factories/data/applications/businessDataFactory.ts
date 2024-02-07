import { NodifiBrokerBibleEnumsIndustry } from '@/types/enums';
import { Factory as BaseFactory, KindDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.BusinessData> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      kind: KindDataFactory.scopeBusiness().create(),
      abnNumber: faker.number.int({ min: 100000000 }).toString(),
      acnNumber: faker.number.int({ min: 100000000 }).toString(),
      registeredBusinessName: faker.company.name(),
      address: faker.location.streetAddress(),
      natureOfBusiness: faker.helpers.objectValue(NodifiBrokerBibleEnumsIndustry),
      dateRegisteredAbn: faker.date.toString(),
      dateRegisteredGst: faker.date.toString(),
      totalMonthlyIncome: MoneyDataFactory.create(),
      totalAssetValue: MoneyDataFactory.create(),
      totalBorrowed: MoneyDataFactory.create(),
      totalOwing: MoneyDataFactory.create(),
      totalMonthlyExpenses: MoneyDataFactory.create(),
      totalRevenue: MoneyDataFactory.create(),
      totalDepreciation: MoneyDataFactory.create(),
      totalProfitBeforeTax: MoneyDataFactory.create(),
    };
  }
}

export const BusinessDataFactory = new Factory();
