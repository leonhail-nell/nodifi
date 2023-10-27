import { Factory } from '@/utils/factories';
import { faker } from '@faker-js/faker';
import { AddressDataFactory } from '../applications/addressDataFactory';

export const CustomerDataFactory = new (class extends Factory<App.Data.Document.CustomerData> {
  protected override definition() {
    return {
      name: faker.person.fullName(),
      address: AddressDataFactory.create(),
      abn: faker.string.numeric(10),
    };
  }

  public person() {
    return this.afterCreate((obj) => ({
      ...obj,
      abn: '',
    }));
  }

  public business() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: faker.company.name(),
    }));
  }

  public withAddress() {
    return this.afterCreate((obj) => ({
      ...obj,
      address: AddressDataFactory.oneTwoThreeFakeStreet().create(),
    }));
  }
})();
