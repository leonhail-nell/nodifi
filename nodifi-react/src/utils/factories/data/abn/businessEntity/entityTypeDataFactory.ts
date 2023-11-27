import { Factory as BaseFactory } from '@/utils/factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.EntityType> {
  protected override definition() {
    return {
      entityTypeCode: faker.string.sample(),
      entityDescription: faker.string.sample(),
    };
  }
}

export const EntityTypeDataFactory = new Factory();
