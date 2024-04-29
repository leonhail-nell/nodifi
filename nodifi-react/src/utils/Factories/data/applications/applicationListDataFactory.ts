import {
  EnumsLenderSlug,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationTarget,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesAppLoanType,
} from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.ApplicationListData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.string.uuid),
      guid: faker.helpers.unique(faker.string.uuid),
      ownerUsername: faker.internet.userName(),
      ownerFirstName: faker.person.firstName(),
      ownerLastName: faker.person.lastName(),
      ownerName: faker.person.fullName(),
      name: faker.lorem.sentence(3),
      type: faker.helpers.objectValue(NodifiEnumValuesAppLoanType),
      loanType: faker.helpers.objectValue(NodifiEnumValuesAppLoanType),
      applicationType: faker.helpers.objectValue(NodifiEnumValuesApplicationType),
      isCommercial: faker.datatype.boolean(),
      target: faker.helpers.objectValue(NodifiEnumValuesApplicationTarget),
      referralType: faker.lorem.word(),
      referralNumber: faker.lorem.word(),
      activeLender: faker.helpers.objectValue(EnumsLenderSlug),
      edited: faker.datatype.boolean(),
      status: faker.helpers.objectValue(NodifiEnumValuesApplicationStatus),
      stage: faker.helpers.objectValue(NodifiEnumValuesApplicationStage),
      createdAt: faker.date.past().toString(),
      updatedAt: faker.date.past().toString(),
      archivedAt: null,
      submittedToAssisterAt: null,
      submittedToLenderAt: null,
      settledAt: null,
    };
  }
}

export const ApplicationListDataFactory = new Factory();
