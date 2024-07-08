import {
  AcnRegistrationDataFactory,
  AddressDetailsDataFactory,
  AddressFullDataFactory,
  EntityStatusDataFactory,
  EntityTypeDataFactory,
  GoodsAndServicesTaxDataFactory,
  IdentifierDataFactory,
  IndividualNameDataFactory,
  OrganisationNameDataFactory,
} from '@/utils/Factories';
import { Factory as BaseFactory } from '@/utils/Factories/factory';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Nodifi.Abr.Data.BusinessEntity> {
  protected override definition() {
    return {
      recordLastUpdatedDate: faker.date.recent().toJSON(),
      ABN: IdentifierDataFactory.createMany(1),
      entityStatus: EntityStatusDataFactory.createMany(2),
      ASICNumber: faker.number.int({ min: 100000000 }).toString(),
      entityType: EntityTypeDataFactory.create(),
      goodsAndServicesTax: GoodsAndServicesTaxDataFactory.createMany(4),
      legalName: IndividualNameDataFactory.createMany(5),
      mainName: OrganisationNameDataFactory.createMany(5),
      mainTradingName: OrganisationNameDataFactory.createMany(5),
      otherTradingName: OrganisationNameDataFactory.createMany(5),
      mainBusinessPhysicalAddress: AddressDetailsDataFactory.createMany(5),
      mainPostalPhysicalAddress: AddressFullDataFactory.create(),
      businessName: OrganisationNameDataFactory.createMany(5),
      ACNCRegistration: AcnRegistrationDataFactory.createMany(5),
    };
  }
}

export const BusinessEntityDataFactory = new Factory();
