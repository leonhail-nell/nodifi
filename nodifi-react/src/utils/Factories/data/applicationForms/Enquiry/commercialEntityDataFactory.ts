import { EnumsCommercialLendingAnzsicDescription } from '@/types/enums';
import { Factory as BaseFactory, FormAddressDataFactory, KindDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.ApplicationForms.Data.Responses.BusinessData> {
  protected override definition() {
    const formatABN = (numberString: string) => (numberString.match(/.{1,3}/g) || []).reverse().join(' ');
    return {
      id: faker.string.uuid(),
      entityType: KindDataFactory.scopeBusiness().create(),
      abn: formatABN(faker.number.int({ min: 10000000000, max: 99999999999 }).toString()),
      acn: formatABN(faker.number.int({ min: 100000000, max: 999999999 }).toString()),
      name: faker.company.name(),
      businessName: faker.company.name(),
      legalEntityName: faker.company.name(),
      address: FormAddressDataFactory.create(),
      industry: faker.helpers.objectValue(EnumsCommercialLendingAnzsicDescription),
      website: faker.internet.url(),
      businessNotes: faker.lorem.paragraph(),
      abnRegistrationDate: faker.date.toString(),
      gstRegistrationDate: faker.date.toString(),
      financialScorecardId: faker.string.uuid(),
    };
  }
}

export const CommercialEntityDataFactory = new Factory();
