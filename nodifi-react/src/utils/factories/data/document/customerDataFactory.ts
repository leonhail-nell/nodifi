import { AddressDataFactory } from '@/utils/factories';
import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Document.CustomerData> {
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
}

export const CustomerDataFactory = new Factory();
