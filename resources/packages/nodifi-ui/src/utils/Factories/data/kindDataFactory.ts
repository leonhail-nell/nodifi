import {
  NodifiEnumKindsBusiness,
  NodifiEnumKindsLoan,
  NodifiEnumKindsPart,
  NodifiEnumKindsPerson,
  NodifiEnumKindsPurchase,
  NodifiEnumKindsReference,
} from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.KindData> {
  protected override definition() {
    const Kinds = {
      ...NodifiEnumKindsLoan,
      ...NodifiEnumKindsPurchase,
    };

    const [name, id] = faker.helpers.objectEntry(Kinds);

    return {
      id,
      name,
    };
  }

  public scopePart() {
    const partKinds = {
      ...NodifiEnumKindsPart,
    };
    const [name, id] = faker.helpers.objectEntry(partKinds);

    return this.afterCreate(() => ({
      id,
      name,
    }));
  }

  public scopePeople() {
    const peopleKinds = {
      ...NodifiEnumKindsPerson,
    };
    const [name, id] = faker.helpers.objectEntry(peopleKinds);

    return this.afterCreate(() => ({
      id,
      name,
    }));
  }

  public scopeBusiness() {
    const businessKinds = {
      ...NodifiEnumKindsBusiness,
    };
    const [name, id] = faker.helpers.objectEntry(businessKinds);

    return this.afterCreate(() => ({
      id,
      name,
    }));
  }

  public scopeReference() {
    type NodifiEnumKindsReferenceWithoutParentKind = Omit<typeof NodifiEnumKindsReference, 'Reference'>;

    const ReferenceKinds: NodifiEnumKindsReferenceWithoutParentKind = {
      Accountant: NodifiEnumKindsReference.Accountant,
      Business: NodifiEnumKindsReference.Business,
      Landlord: NodifiEnumKindsReference.Landlord,
      Personal: NodifiEnumKindsReference.Personal,
    };

    const [name, id] = faker.helpers.objectEntry(ReferenceKinds);

    return this.afterCreate(() => ({
      id,
      name,
    }));
  }
}

export const KindDataFactory = new Factory();
