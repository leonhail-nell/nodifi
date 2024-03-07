import { Factory as BaseFactory, KindDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.PersonData> {
  protected override definition() {
    return {
      id: faker.string.uuid(),
      kind: KindDataFactory.scopeBusiness().create(),
      parentPartKind: KindDataFactory.scopePeople().create(),
      fullname: faker.name.fullName(),
      firstname: faker.name.firstName(),
      lastname: faker.name.lastName(),
      mobileNumber: faker.phone.number(),
      otherNumber: faker.phone.number(),
      email: faker.internet.email(),
      dateOfBirth: null,
      gender: null,
      maritalStatus: null,
      numberOfDependants: null,
      ageOfDependants: '4',
      primaryCountryOfCitizenship: 'Australia',
      secondaryCountryOfCitizenship: '',
      visa: '',
      visaExpiry: null,
      driversLicenceNumber: '',
      driversLicenceCardNumber: '',
      driversLicenceState: '',
      driversLicenceExpiry: '',
      medicareNumber: '',
      medicarePositionOnCard: null,
      medicareExpiry: '',
      medicareColourOfCard: null,
      passportNumber: '',
      passportCountryOfIssue: null,
      passportExpiry: null,
      creditStatus: '',
      comprehensiveCreditScore: 100,
      previousBankrupt: '',
      bankruptcyStatus: '',
      bankruptcyDeclaredDate: null,
      bankruptcyDischargeDate: null,
      totalOccupancyTerm: 1,
      totalEmploymentTerm: 1,
      totalMonthlyIncome: MoneyDataFactory.create(),
      totalAssetValue: MoneyDataFactory.create(),
      totalBorrowed: MoneyDataFactory.create(),
      totalOwing: MoneyDataFactory.create(),
      totalMonthlyExpenses: MoneyDataFactory.create(),
      totalRevenue: MoneyDataFactory.create(),
      totalDepreciation: MoneyDataFactory.create(),
      totalProfitBeforeTax: MoneyDataFactory.create(),
    };
  }
}

export const PeopleDataFactory = new Factory();
