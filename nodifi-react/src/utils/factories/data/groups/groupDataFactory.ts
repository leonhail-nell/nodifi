import { Factory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

export const GroupDataFactory = new (class extends Factory<App.Data.Groups.GroupData> {
  public override definition() {
    return {
      id: faker.helpers.unique(faker.number.int),
      name: faker.lorem.word(),
      slug: faker.lorem.slug(),
      groupType: null,
      canOwnApplications: faker.datatype.boolean(),
      parentId: null,
      organisationId: null,
      primaryColour: null,
      secondaryColour: null,
      tertiaryColour: null,
      logoUrl: '',
      topSixLenders: [],
      widget: null,
    };
  }
})();
