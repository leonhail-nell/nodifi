import { AddressDataFactory } from '@/utils/factories';
import { Factory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

export const LenderDataFactory = new (class extends Factory<App.Data.LenderData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      name: faker.company.name(),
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
})();
