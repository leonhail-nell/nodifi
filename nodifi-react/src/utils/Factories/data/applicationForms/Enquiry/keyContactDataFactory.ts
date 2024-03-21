import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';
import { FormAddressDataFactory } from '../formAddressDataFactory';

class Factory extends BaseFactory<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData> {
  protected override definition() {
    const model = {
      id: faker.helpers.unique(faker.string.uuid),
      personalDetails: {
        firstName: faker.person.firstName(),
        middleName: faker.person.middleName(),
        lastName: faker.person.lastName(),
        fullName: faker.person.fullName(),
        phone: faker.phone.number(),
        email: faker.internet.email(),
        address: FormAddressDataFactory.create(),
      },
      commercialRole: faker.person.jobTitle(),
    };
    return model;
  }

  public withFullName(fullName: string) {
    return this.afterCreate((existing) => ({
      ...existing,
      personalDetails: {
        ...existing.personalDetails,
        fullName: fullName,
      },
    }));
  }
}

export const KeyContactDataFactory = new Factory();
