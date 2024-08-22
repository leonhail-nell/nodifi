import { NodifiEnumValuesFrequency, NodifiEnumValuesLoanType, NodifiEnumValuesSaleType } from '@/types/enums';
import { Factory as BaseFactory, KindDataFactory, LenderDataFactory, MoneyDataFactory } from '@/utils/Factories';
import { faker } from '@faker-js/faker';

class Factory extends BaseFactory<App.Data.Applications.LoanData> {
  protected override definition() {
    return {
      id: faker.helpers.unique(faker.string.uuid),
      kind: KindDataFactory.create(),
      purchasePrice: MoneyDataFactory.create(),
      lender: LenderDataFactory.create(),
      lenderReference: faker.lorem.words(),
      actualMonthlyPayments: MoneyDataFactory.create(),
      actualBalloon: MoneyDataFactory.create(),
      totalCommissions: MoneyDataFactory.create(),
      actualBrokerCommission: MoneyDataFactory.create(),
      financeForBusiness: faker.datatype.boolean(),
      loanType: faker.helpers.objectValue(NodifiEnumValuesLoanType),
      actualTermMonths: faker.number.int({
        max: 60,
        min: 12,
      }),
      actualCustomerRate: faker.number.float({
        max: 10,
        min: 4,
        precision: 2,
      }),
      actualBaseRate: faker.number.float({
        max: 10,
        min: 4,
        precision: 2,
      }),
      actualBrokerFee: MoneyDataFactory.create(),
      actualPaymentFrequency: faker.helpers.objectValue(NodifiEnumValuesFrequency),
      actualPaymentTerms: faker.lorem.sentence(),
      actualAccountFee: MoneyDataFactory.create(),
      saleType: faker.helpers.objectValue(NodifiEnumValuesSaleType),
      actualTotalAmountFinanced: MoneyDataFactory.create(),
      cashDeposit: MoneyDataFactory.create(),
      tradeInAmount: MoneyDataFactory.create(),
      payoutAmount: MoneyDataFactory.create(),
      requiredLoanAmount: MoneyDataFactory.create(),
      originationFee: MoneyDataFactory.create(),
      establishmentFee: MoneyDataFactory.create(),
      riskFee: MoneyDataFactory.create(),
      ppsrFee: MoneyDataFactory.create(),
      totalBankFees: MoneyDataFactory.create(),
      personalLoanReason: faker.lorem.paragraph(),
      payoutQuote: MoneyDataFactory.create(),
      payoutExpiry: null,
      actualPayoutAmount: MoneyDataFactory.create(),
      actualOtherBankFees: MoneyDataFactory.create(),
      originationFeeFinanced: faker.datatype.boolean(),
      riskFeeFinanced: faker.datatype.boolean(),
      ppsrFeeFinanced: faker.datatype.boolean(),
      otherBankFeesFinanced: faker.datatype.boolean(),
      bankFeesFinanced: faker.datatype.boolean(),
      actualLenderRebate: MoneyDataFactory.create(),
    };
  }

  public withLenderReference(): this {
    return this.afterCreate((loan) => ({
      ...loan,
      lenderReference: 'Application for Jetski #123',
    }));
  }

  public withOriginationAndBrokerage(): this {
    return this.afterCreate((loan) => ({
      ...loan,
      actualBrokerCommission: MoneyDataFactory.create({
        value: '110.00',
        currency: '$110.00',
      }),
      originationFee: MoneyDataFactory.create({
        value: '52.00',
        currency: '$52.00',
      }),
    }));
  }
}

export const LoanDataFactory = new Factory();
