import { EnumsCommercialLendingAnzsicDescription } from '@/types/enums';
import { Factory as BaseFactory, KindDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.BusinessData> {
  protected override definition() {
    const formatABN = (numberString: string) => (numberString.match(/.{1,3}/g) || []).reverse().join(' ');
    return {
      id: faker.string.uuid(),
      kind: KindDataFactory.scopeBusiness().create(),
      abnNumber: formatABN(faker.number.int({ min: 10000000000, max: 99999999999 }).toString()),
      acnNumber: formatABN(faker.number.int({ min: 100000000, max: 999999999 }).toString()),
      registeredBusinessName: faker.company.name(),
      address: faker.location.streetAddress(),
      natureOfBusiness: faker.helpers.objectValue(EnumsCommercialLendingAnzsicDescription),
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
