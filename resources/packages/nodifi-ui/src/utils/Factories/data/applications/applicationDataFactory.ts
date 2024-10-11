import {
  EnumsLenderSlug,
  NodifiEnumApplicantType,
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationTarget,
  NodifiEnumValuesApplicationType,
  TypeOfNodifiEnumValuesAppLoanType,
} from '@/types/enums';
import { Factory as BaseFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';
import { MoneyDataFactory } from '../moneyDataFactory';

class Factory extends BaseFactory<App.Data.Applications.ApplicationData & { type: TypeOfNodifiEnumValuesAppLoanType }> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.string.uuid),
      guid: faker.helpers.unique(faker.string.uuid),
      ownerUsername: faker.internet.userName(),
      ownerFirstName: faker.person.firstName(),
      ownerLastName: faker.person.lastName(),
      ownerName: faker.person.fullName(),
      name: faker.lorem.sentence(3),
      complianceDocumentType: null,
      type: faker.helpers.objectValue(NodifiEnumValuesAppLoanType),
      loanType: faker.helpers.objectValue(NodifiEnumValuesAppLoanType),
      applicationType: faker.helpers.objectValue(NodifiEnumValuesApplicationType),
      applicantType: faker.helpers.objectValue(NodifiEnumApplicantType),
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
      totalAssetValue: MoneyDataFactory.create(),
      totalBorrowed: MoneyDataFactory.create(),
      totalOwing: MoneyDataFactory.create(),
      totalMonthlyExpenses: MoneyDataFactory.create(),
      totalMonthlyIncome: MoneyDataFactory.create(),
      totalMonthlySurplus: MoneyDataFactory.create(),
      notes: faker.lorem.paragraphs(),
      actualEarlyPayoutDate: faker.date.future().toString(),
    };
  }
}

export const ApplicationDataFactory = new Factory();
