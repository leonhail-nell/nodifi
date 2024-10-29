import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Groups.GroupData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.string.uuid),
      name: faker.lorem.word(),
      slug: faker.lorem.slug(),
      groupType: null,
      canOwnApplications: faker.datatype.boolean(),
      parentId: null,
      organisationId: null,
      primaryColour: null,
      secondaryColour: null,
      tertiaryColour: null,
      sidebarColour: null,
      sidebarTextColour: null,
      logoUrl: '',
      topSixLenders: [],
      widget: null,
      canUseEquifax: faker.datatype.boolean(),
      accountName: null,
      bsbNumber: null,
      accountNumber: null,
    };
  }
}

export const GroupDataFactory = new Factory();
