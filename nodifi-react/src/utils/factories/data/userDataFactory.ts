import { faker } from '@faker-js/faker';
import { Factory } from '../factory';
import { GroupDataFactory } from './groups/groupDataFactory';
import { UserSettingDataFactory } from './userSettingDataFactory';

export const UserDataFactory = new (class extends Factory<App.Data.UserData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      name: faker.person.fullName(),
      username: faker.internet.userName(),
      email: faker.internet.email(),
      groups: GroupDataFactory.createMany(2),
      userSettings: UserSettingDataFactory.create(),
      defaultGroup: null,
    };
  }

  public withDefaultGroup() {
    return this.afterCreate((obj) => {
      const defaultGroup = GroupDataFactory.create();

      return {
        ...obj,
        groups: [...obj.groups, defaultGroup],
        defaultGroup,
      };
    });
  }

  public testAdmin() {
    return this.afterCreate((obj) => ({
      ...obj,
      name: 'Testing Admin',
      username: 'testing.admin',
      email: 'testing.admin@nodifi.com.au',
    }));
  }
})();
