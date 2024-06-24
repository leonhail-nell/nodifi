import { EnumsApplicationsRoleType } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';
import { KindDataFactory } from './kindDataFactory';

class Factory extends BaseFactory<App.Data.Applications.RoleData> {
  protected override definition() {
    const model = {
      key: faker.helpers.unique(faker.string.uuid),
      type: faker.helpers.objectEntry(EnumsApplicationsRoleType)[0],
      kind: KindDataFactory.create(),
      parentKind: KindDataFactory.create(),
      title: faker.person.fullName(),
      primaryDetail: faker.phone.number(),
      secondaryDetail: faker.internet.email(),
      children: [],
    };
    return model;
  }

  public exampleBusiness() {
    return this.afterCreate((obj) => ({
      ...obj,
      type: EnumsApplicationsRoleType.Business,
      kind: KindDataFactory.scopeBusiness().create(),
      parentKind: null,
      title: faker.company.name(),
      primaryDetail: faker.commerce.department(),
      secondaryDetail: faker.internet.email(),
    }));
  }

  public examplePerson(name?: string | undefined) {
    return this.afterCreate((obj) => ({
      ...obj,
      type: EnumsApplicationsRoleType.Person,
      kind: KindDataFactory.scopePart().create(),
      parentKind: null,
      title: name ?? faker.person.fullName(),
      primaryDetail: faker.phone.number(),
      secondaryDetail: faker.internet.email(),
    }));
  }
}

export const RoleDataFactory = new Factory();
