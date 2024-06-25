import { RelationshipOptions } from '@/constants';
import { NodifiEnumKindsReference, TypeOfNodifiEnumValuesRelationship } from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';
import { KindDataFactory } from '../kindDataFactory';

class Factory extends BaseFactory<App.Data.Applications.ReferenceData> {
  protected override definition() {
    const ReferenceKind = KindDataFactory.scopeReference().create();

    return {
      id: faker.helpers.unique(faker.string.uuid),
      kind: ReferenceKind,
      relationship: RelationshipOptions[NodifiEnumKindsReference.Business][0]
        ?.value as TypeOfNodifiEnumValuesRelationship,
      name: faker.name.fullName(),
      businessName: faker.company.name(),
      address: `${faker.address.streetAddress()} ${faker.address.city()}, ${faker.address.state()}, ${faker.address.zipCode()}`,
      phone: faker.phone.number(),
      email: faker.internet.email(),
    };
  }
}

export const ReferencesFactory = new Factory();
