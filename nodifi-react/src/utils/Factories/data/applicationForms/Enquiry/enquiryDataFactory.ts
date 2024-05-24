import { EnumsCommercialLendingConductRating } from '@/types/enums';
import { Factory as BaseFactory, CommercialEntityDataFactory, KeyContactDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      applicationGuid: faker.string.uuid(),
      keyContacts: [],
      primaryBorrower: null,
      initialRequirements: faker.lorem.paragraph(),
      customerBackground: faker.lorem.paragraph(),
      businessStrategy: faker.lorem.paragraph(),
      managementExperience: faker.lorem.paragraph(),
      numberOfEmployees: null,
      primaryBank: null,
      tenureWithBank: null,
      otherLenders: [],
      financialConduct: faker.helpers.objectEntry(EnumsCommercialLendingConductRating)[1],
      atoConduct: faker.helpers.objectEntry(EnumsCommercialLendingConductRating)[1],
    };
  }

  public withKeyContacts(size: number) {
    return this.afterCreate((existing) => ({
      ...existing,
      keyContacts: KeyContactDataFactory.createMany(size),
    }));
  }

  public withSingleKeyContact(name: string) {
    return this.afterCreate((existing) => ({
      ...existing,
      keyContacts: [KeyContactDataFactory.withFullName(name).create()],
    }));
  }

  public withPrimaryBorrower() {
    return this.afterCreate((existing) => ({
      ...existing,
      primaryBorrower: CommercialEntityDataFactory.create(),
    }));
  }
}

export const EnquiryDataFactory = new Factory();
