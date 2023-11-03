import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.UserListData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      name: faker.person.fullName(),
      username: faker.internet.userName(),
      email: faker.internet.email(),
    };
  }

  public testAdmin() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: 'Testing Admin',
      username: 'testing.admin',
      email: 'testing.admin@nodifi.com.au',
    }));
  }

  public testUser() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: 'Testing User',
      username: 'testing.user',
      email: 'testing.user@nodifi.com.au',
    }));
  }
}

export const UserListDataFactory = new Factory();
