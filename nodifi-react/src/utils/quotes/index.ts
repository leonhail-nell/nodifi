import { QuoteType } from '@/constants';
import { QuoteFormSchemaType } from '@/pages';
import {
  NodifiEnumValuesAppLoanType,
  TypeOfEnumsQuoteTermRequested,
  TypeOfNodifiEnumValuesCondition,
  TypeOfNodifiEnumValuesIncomeVerificationMethod,
  TypeOfNodifiEnumValuesPaymentTerm,
  TypeOfNodifiEnumValuesSaleType,
} from '@/types/enums';
import { transformCurrencyToStringNumeric } from '@/utils';
import { maskitoParseNumber } from '@maskito/kit';

export const transformQuote = (data: App.Data.Quotes.QuoteSettingDetailedData): QuoteFormSchemaType => {
  const baseQuoteForm = {
    id: data.id,
    results: data.results,
    assetInformation: {
      assetType: data.assetType,
      assetSubtype: data.assetSubType,
      vendorType: data.vendorType as Extract<TypeOfNodifiEnumValuesSaleType, 'Dealer' | 'Private Sale' | 'Refinance'>,
      assetCondition: data.vehicleCondition as Extract<TypeOfNodifiEnumValuesCondition, 'New' | 'Used'>,
      vehicleKnown: !!data.nvic,
      nvic: data.nvic,
      yearOfManufacture: data.vehicleYear,
    },
    loanRequirements: {
      purchasePrice: String(data.vehiclePurchasePrice),
      cashDeposit: String(data.deposit),
      tradeInValue: String(data.tradeValue),
      payoutAmount: String(data.payoutAmount),
      requiredLoanAmount: String(data.amountRequired),
      balloonMethod: '$',
      balloon: String(data.balloonRequested),
      preferredLoanTerm: data.termRequested as TypeOfEnumsQuoteTermRequested,
      paymentTerms: data.paymentTerms as TypeOfNodifiEnumValuesPaymentTerm,
    },
    quoteCustomisation: {
      originationFee: data.requestedBrokerFee,
      customerRateReduction: data.customerRateReduction,
      preferredRate: data.requestedWritingRate,
    },
  } as const;

  if (data.loanProduct === NodifiEnumValuesAppLoanType.ConsumerAsset) {
    return {
      ...baseQuoteForm,
      type: QuoteType.personal,
      templateDetails: {
        name: data.name,
        description: data.description,
      },
      applicantSituation: {
        dateOfBirth: data.dateOfBirth ? new Date(data.dateOfBirth) : new Date(),
        employmentType: data.employmentType,
        residentialStatus: data.residentialStatus,
        hasInvestmentProperty: !!data.propertyOwner,
        creditDefaults: data.creditDefaults,
        bankruptcyClaimed: !!data.previousBankrupt,
        hasCreditScore: !!data.creditScore,
        creditScore: data.creditScore,
      },
    };
  } else {
    return {
      ...baseQuoteForm,
      type: QuoteType.business,
      templateDetails: {
        name: data.name,
        description: data.description,
      },
      applicantSituationCommercial: {
        employmentType: data.employmentType,
        residentialStatus: data.residentialStatus,
        hasInvestmentProperty: !!data.propertyOwner,
        creditDefaults: data.creditDefaults,
        bankruptcyClaimed: !!data.previousBankrupt,
        incomeVerificationMethod: '' as TypeOfNodifiEnumValuesIncomeVerificationMethod, // needs adding
        abnRegisteredDate: new Date(), // needs adding
        gstRegistrationDate: new Date(), // needs adding
        isGstRegistered: false, // needs adding
        hasCreditScore: !!data.creditScore,
        creditScore: data.creditScore,
      },
    };
  }
};

export const parseQuoteForMutation = (data: QuoteFormSchemaType, isTemplate: boolean = false) => {
  if (data.type === QuoteType.personal) {
    return {
      id: data.id,
      name: data.templateDetails.name,
      description: data.templateDetails.description,
      loanProduct: NodifiEnumValuesAppLoanType.ConsumerAsset,
      assetType: data.assetInformation?.assetType,
      subAssetType: data.assetInformation?.assetSubtype,
      saleType: data.assetInformation?.vendorType,
      assetCondition: data.assetInformation?.assetCondition,
      nvic: data.assetInformation?.nvic || '',
      assetYear: data.assetInformation?.yearOfManufacture,
      purchasePrice: data.loanRequirements?.purchasePrice ? maskitoParseNumber(data.loanRequirements.purchasePrice) : 0,
      deposit: data.loanRequirements?.cashDeposit ? maskitoParseNumber(data.loanRequirements.cashDeposit) : 0,
      tradeInValue: data.loanRequirements?.tradeInValue ? maskitoParseNumber(data.loanRequirements.tradeInValue) : 0,
      payoutAmount: data.loanRequirements?.payoutAmount ? maskitoParseNumber(data.loanRequirements.payoutAmount) : 0,
      amountRequired: data.loanRequirements?.requiredLoanAmount
        ? maskitoParseNumber(data.loanRequirements.requiredLoanAmount)
        : 0,
      balloonRequested: data.loanRequirements?.balloon ? maskitoParseNumber(data.loanRequirements.balloon) : 0,
      termRequested: data.loanRequirements?.preferredLoanTerm,
      dateOfBirth: data.applicantSituation?.dateOfBirth,
      employmentStatus: data.applicantSituation?.employmentType,
      residentialStatus: data.applicantSituation?.residentialStatus,
      propertyOwner: data.applicantSituation?.hasInvestmentProperty,
      paymentTerms: data.loanRequirements.paymentTerms,
      creditStatus: data.applicantSituation?.creditDefaults,
      previouslyBankrupt: data.applicantSituation?.bankruptcyClaimed,
      creditScore: data.applicantSituation?.creditScore || undefined,
      requestedBrokerFee: transformCurrencyToStringNumeric(data.quoteCustomisation?.originationFee),
      customerDiscountRate: data.quoteCustomisation?.customerRateReduction,
      template: isTemplate,
    };
  }

  return {
    id: data.id,
    name: data.templateDetails.name,
    description: data.templateDetails.description,
    loanProduct: NodifiEnumValuesAppLoanType.CommercialAsset,
    assetType: data.assetInformation?.assetType,
    subAssetType: data.assetInformation?.assetSubtype,
    saleType: data.assetInformation?.vendorType,
    assetCondition: data.assetInformation?.assetCondition,
    nvic: data.assetInformation?.nvic || '',
    assetYear: data.assetInformation?.yearOfManufacture,
    purchasePrice: data.loanRequirements?.purchasePrice ? maskitoParseNumber(data.loanRequirements.purchasePrice) : 0,
    deposit: data.loanRequirements?.cashDeposit ? maskitoParseNumber(data.loanRequirements.cashDeposit) : 0,
    tradeInValue: data.loanRequirements?.tradeInValue ? maskitoParseNumber(data.loanRequirements.tradeInValue) : 0,
    payoutAmount: data.loanRequirements?.payoutAmount ? maskitoParseNumber(data.loanRequirements.payoutAmount) : 0,
    amountRequired: data.loanRequirements?.requiredLoanAmount
      ? maskitoParseNumber(data.loanRequirements.requiredLoanAmount)
      : 0,
    balloonRequested: data.loanRequirements?.balloon ? maskitoParseNumber(data.loanRequirements.balloon) : 0,
    termRequested: data.loanRequirements?.preferredLoanTerm,
    paymentTerms: data.loanRequirements.paymentTerms,
    employmentStatus: data.applicantSituationCommercial?.employmentType,
    residentialStatus: data.applicantSituationCommercial?.residentialStatus,
    propertyOwner: data.applicantSituationCommercial?.hasInvestmentProperty,
    creditStatus: data.applicantSituationCommercial?.creditDefaults,
    previouslyBankrupt: data.applicantSituationCommercial?.bankruptcyClaimed,
    creditScore: data.applicantSituationCommercial?.creditScore || undefined,
    requestedBrokerFee: transformCurrencyToStringNumeric(data.quoteCustomisation?.originationFee),
    preferredRate: data.quoteCustomisation?.preferredRate,
    customerDiscountRate: '0',
    template: isTemplate,
  };
};
