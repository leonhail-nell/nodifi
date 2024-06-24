import { Factory as BaseFactory, KindDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData> {
  private formatABN = (numberString: string) => (numberString.match(/.{1,3}/g) || []).reverse().join(' ');

  protected override definition() {
    return {
      id: faker.string.numeric(23),
      kind: KindDataFactory.scopeBusiness().create(),
      parentKind: KindDataFactory.scopeBusiness().create(),
      name: faker.company.name(),
      abn:
        faker.helpers.maybe(() =>
          this.formatABN(faker.number.int({ min: 10000000000, max: 99999999999 }).toString())
        ) || '',
      acn: '',
    };
  }
}

export const RoleTreeBusinessEntityDataFactory = new Factory();
