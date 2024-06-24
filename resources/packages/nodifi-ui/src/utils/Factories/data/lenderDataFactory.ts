import { AddressDataFactory, Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.LenderData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      name: faker.company.name(),
      value: faker.company.name(),
      label: faker.company.name(),
      slug: faker.lorem.slug(),
      businessName: `${faker.company.name()} Pty Ltd`,
      address: AddressDataFactory.create(),
    };
  }

  public exampleLender() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: 'Example Lender',
      slug: 'example-lender',
      businessName: 'Example Lender Pty Ltd',
      address: AddressDataFactory.netley().create(),
    }));
  }
}

export const LenderDataFactory = new Factory();
