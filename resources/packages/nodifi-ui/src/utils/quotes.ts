import { maskitoParseNumber } from '@maskito/kit';
import {
  EnumsApplicationsProductType,
  EnumsQuoteElectricVehicle,
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesResidentialSituation,
  TypeOfEnumsQuoteAssetType,
  TypeOfEnumsQuoteElectricVehicle,
  TypeOfEnumsQuoteTermRequested,
  TypeOfNodifiEnumValuesCondition,
  TypeOfNodifiEnumValuesCreditStatus,
  TypeOfNodifiEnumValuesEmploymentJobStatus,
  TypeOfNodifiEnumValuesIncomeVerificationMethod,
  TypeOfNodifiEnumValuesPaymentTerm,
  TypeOfNodifiEnumValuesResidentialSituation,
  TypeOfNodifiEnumValuesSaleType,
} from '@nodifi/types';
import { format } from 'date-fns';
import { BrokerageMethods, DateFormat, TypeOfBrokerageMethods } from '../constants';
import { CreateQuoteRequest } from '../hooks/Quotes/useCreateQuote';
import { QuoteFormSchemaType } from '../schemas';
import { transformCurrencyToStringNumeric } from './transformNumberToCurrency';

export const transformRunQuoteResponse = (
  data: CreateQuoteRequest & { results: App.Data.Quotes.ResultData[] }
): QuoteFormSchemaType => {
  const baseQuoteForm = {
    id: data.id,
    template: data.template,
    results: data.results,
    assetInformation: {
      assetType: (data.assetType ?? '') as TypeOfEnumsQuoteAssetType,
      assetSubtype: data.subAssetType ?? '',
      electricVehicle: (data.electricVehicle || EnumsQuoteElectricVehicle.No) as TypeOfEnumsQuoteElectricVehicle,
      vendorType: (data.saleType ?? '') as Extract<
        TypeOfNodifiEnumValuesSaleType,
        'Dealer' | 'Private Sale' | 'Refinance'
      >,
      assetCondition: (data.assetCondition ?? '') as Extract<TypeOfNodifiEnumValuesCondition, 'New' | 'Used'>,
      vehicleKnown: !!data.nvic,
      assetNvic: data.nvic ?? '',
      yearOfManufacture: data.assetYear ?? '',
    },
    loanRequirements: {
      purchasePrice: String(data.purchasePrice),
      cashDeposit: String(data.deposit),
      tradeInValue: String(data.tradeInValue),
      payoutAmount: String(data.payoutAmount),
      requiredLoanAmount: String(data.amountRequired),
      balloon: data.balloon,
      preferredLoanTerm: (data.termRequested ?? '') as TypeOfEnumsQuoteTermRequested,
      paymentTerms: (data.paymentTerms ?? '') as TypeOfNodifiEnumValuesPaymentTerm,
    },
    quoteCustomisation: {
      originationFee: data.requestedBrokerFee ?? '',
      customerRateReduction: data.customerDiscountRate ?? '',
      preferredRate: data.preferredRate ?? '',
      brokerageAmount: String(data.brokerageAmount) ?? '',
      brokerageMethod: (data.brokerageMethod as TypeOfBrokerageMethods) ?? BrokerageMethods.dollar,
      incomeVerificationMethod: data.businessIncomeVerificationMethod as TypeOfNodifiEnumValuesIncomeVerificationMethod,
    },
  } as const;

  if (data.loanProduct === NodifiEnumValuesAppLoanType.ConsumerAsset) {
    return {
      ...baseQuoteForm,
      type: EnumsApplicationsProductType.ConsumerLoan,
      templateDetails: {
        name: data.name ?? '',
        description: data.description ?? '',
      },
      applicantSituation: {
        dateOfBirth: data.dateOfBirth ? new Date(data.dateOfBirth) : undefined,
        employmentType: (data.employmentStatus ?? '') as TypeOfNodifiEnumValuesEmploymentJobStatus,
        residentialStatus: (data.residentialStatus ?? '') as TypeOfNodifiEnumValuesResidentialSituation,
        hasInvestmentProperty: !!data.propertyOwner,
        creditDefaults: (data.creditStatus ?? '') as TypeOfNodifiEnumValuesCreditStatus,
        bankruptcyClaimed: !!data.previouslyBankrupt,
        hasCreditScore: !!data.creditScore,
        creditScore: data.creditScore ?? '',
      },
    };
  } else {
    return {
      ...baseQuoteForm,
      type: EnumsApplicationsProductType.ChattelMortgageSSA,
      templateDetails: {
        name: data.name || '',
        description: data.description || '',
      },
      applicantSituationCommercial: {
        employmentType: (data.employmentStatus || '') as TypeOfNodifiEnumValuesEmploymentJobStatus,
        residentialStatus: (data.residentialStatus || '') as TypeOfNodifiEnumValuesResidentialSituation,
        hasInvestmentProperty: !!data.propertyOwner,
        creditDefaults: (data.creditStatus || '') as TypeOfNodifiEnumValuesCreditStatus,
        bankruptcyClaimed: !!data.previouslyBankrupt,
        incomeVerificationMethod:
          data.businessIncomeVerificationMethod as TypeOfNodifiEnumValuesIncomeVerificationMethod,
        abnRegisteredDate: data.abnRegisteredTerm ? new Date(data.abnRegisteredTerm) : undefined,
        gstRegistrationDate: data.gstRegisteredTerm ? new Date(data.gstRegisteredTerm) : undefined,
        isGstRegistered: !!data.gstRegisteredTerm,
        hasCreditScore: !!data.creditScore,
        creditScore: data.creditScore,
      },
    };
  }
};

export const transformQuote = (data: App.Data.Quotes.QuoteSettingDetailedData): QuoteFormSchemaType => {
  const baseQuoteForm = {
    id: data.id,
    results: data.results,
    template: Boolean(data.template),
    assetInformation: {
      assetType: data.assetType,
      assetSubtype: data.assetSubType,
      electricVehicle: (data.electricVehicle || EnumsQuoteElectricVehicle.No) as TypeOfEnumsQuoteElectricVehicle,
      vendorType: data.vendorType as Extract<TypeOfNodifiEnumValuesSaleType, 'Dealer' | 'Private Sale' | 'Refinance'>,
      assetCondition: data.vehicleCondition as Extract<TypeOfNodifiEnumValuesCondition, 'New' | 'Used'>,
      vehicleKnown: !!data.nvic,
      assetNvic: data.nvic,
      yearOfManufacture: data.vehicleYear,
    },
    loanRequirements: {
      purchasePrice: String(data.vehiclePurchasePrice),
      cashDeposit: String(data.deposit),
      tradeInValue: String(data.tradeValue),
      payoutAmount: String(data.payoutAmount),
      requiredLoanAmount: String(data.amountRequired),
      balloon: {
        method: data.balloon.method,
        amount: data.balloon.amount.value,
        percentage: String(data.balloon.percentage),
      },
      preferredLoanTerm: data.termRequested as TypeOfEnumsQuoteTermRequested,
      paymentTerms: data.paymentTerms as TypeOfNodifiEnumValuesPaymentTerm,
    },
    quoteCustomisation: {
      isForBusiness: data.loanProduct === NodifiEnumValuesAppLoanType.CommercialAsset,
      originationFee: data.requestedBrokerFee,
      customerRateReduction: data.customerRateReduction,
      preferredRate: data.brokerageMethod === BrokerageMethods.preferredRate ? data.requestedWritingRate : '',
      brokerageMethod: brokerageMethod(data.brokerageMethod),
      brokerageAmount:
        data.brokerageMethod !== BrokerageMethods.preferredRate && data.brokerageAmount
          ? String(data.brokerageAmount)
          : '',
      incomeVerificationMethod: data.businessIncomeVerificationMethod as TypeOfNodifiEnumValuesIncomeVerificationMethod,
    },
  } as const;

  if (data.loanProduct === NodifiEnumValuesAppLoanType.ConsumerAsset) {
    return {
      ...baseQuoteForm,
      type: EnumsApplicationsProductType.ConsumerLoan,
      templateDetails: {
        name: data.name ?? 'Quote',
        description: data.description || '',
      },
      applicantSituation: {
        dateOfBirth: data.dateOfBirth ? new Date(data.dateOfBirth) : undefined,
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
      type: EnumsApplicationsProductType.ChattelMortgageSSA,
      templateDetails: {
        name: data.name ?? 'Quote',
        description: data.description || '',
      },
      applicantSituationCommercial: {
        employmentType: data.employmentType,
        residentialStatus: data.residentialStatus,
        hasInvestmentProperty: !!data.propertyOwner,
        creditDefaults: data.creditDefaults,
        bankruptcyClaimed: !!data.previousBankrupt,
        incomeVerificationMethod:
          data.businessIncomeVerificationMethod as TypeOfNodifiEnumValuesIncomeVerificationMethod,
        abnRegisteredDate: data.abnRegisteredTerm ? new Date(data.abnRegisteredTerm) : undefined,
        gstRegistrationDate: data.gstRegisteredTerm ? new Date(data.gstRegisteredTerm) : undefined,
        isGstRegistered: !!data.gstRegisteredTerm,
        hasCreditScore: !!data.creditScore,
        creditScore: data.creditScore,
      },
    };
  }
};

export const transformQuoteForMutation = (data: QuoteFormSchemaType, isTemplate: boolean = false) => {
  if (data.type === EnumsApplicationsProductType.ConsumerLoan) {
    const ownsProperty =
      data.applicantSituation.residentialStatus === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
      data.applicantSituation.residentialStatus === NodifiEnumValuesResidentialSituation.OwnOutright ||
      data.applicantSituation.hasInvestmentProperty;

    return {
      id: data.id,
      name: data.templateDetails.name,
      description: data.templateDetails.description,
      loanProduct: NodifiEnumValuesAppLoanType.ConsumerAsset,
      assetType: data.assetInformation.assetType,
      subAssetType: data.assetInformation.assetSubtype,
      saleType: data.assetInformation.vendorType,
      assetCondition: data.assetInformation.assetCondition,
      electricVehicle: data.assetInformation.electricVehicle || EnumsQuoteElectricVehicle.No,
      nvic: data.assetInformation.assetNvic || '',
      assetRetailValue: parseInt(data.assetInformation.assetRetailValue || '0'),
      assetDealerValue: data.assetInformation.assetDealerValue
        ? parseInt(data.assetInformation.assetDealerValue)
        : undefined,
      assetYear: data.assetInformation.yearOfManufacture,
      purchasePrice: data.loanRequirements.purchasePrice ? maskitoParseNumber(data.loanRequirements.purchasePrice) : 0,
      deposit: data.loanRequirements.cashDeposit ? maskitoParseNumber(data.loanRequirements.cashDeposit) : 0,
      tradeInValue: data.loanRequirements.tradeInValue ? maskitoParseNumber(data.loanRequirements.tradeInValue) : 0,
      payoutAmount: data.loanRequirements.payoutAmount ? maskitoParseNumber(data.loanRequirements.payoutAmount) : 0,
      amountRequired: data.loanRequirements.requiredLoanAmount
        ? maskitoParseNumber(data.loanRequirements.requiredLoanAmount)
        : 0,
      balloon: {
        method: data.loanRequirements.balloon.method,
        amount: data.loanRequirements.balloon.amount,
        percentage: data.loanRequirements.balloon.percentage,
      },
      termRequested: data.loanRequirements.preferredLoanTerm,
      dateOfBirth: data.applicantSituation.dateOfBirth
        ? format(data.applicantSituation.dateOfBirth, DateFormat.YEAR_MONTH_DAY)
        : undefined,
      employmentStatus: data.applicantSituation.employmentType,
      residentialStatus: data.applicantSituation.residentialStatus,
      propertyOwner: ownsProperty,
      creditStatus: data.applicantSituation.creditDefaults,
      previouslyBankrupt: data.applicantSituation.bankruptcyClaimed,
      creditScore: data.applicantSituation.creditScore || undefined,
      requestedBrokerFee: transformCurrencyToStringNumeric(data.quoteCustomisation.originationFee || '0'),
      customerDiscountRate: data.quoteCustomisation.customerRateReduction || '0',
      template: isTemplate,
    };
  }
  const ownsProperty =
    data.applicantSituationCommercial.residentialStatus ===
      NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
    data.applicantSituationCommercial.residentialStatus === NodifiEnumValuesResidentialSituation.OwnOutright ||
    data.applicantSituationCommercial.hasInvestmentProperty;

  return {
    id: data.id,
    name: data.templateDetails.name,
    description: data.templateDetails.description,
    loanProduct: NodifiEnumValuesAppLoanType.CommercialAsset,
    assetType: data.assetInformation.assetType,
    subAssetType: data.assetInformation.assetSubtype,
    saleType: data.assetInformation.vendorType,
    electricVehicle: data.assetInformation.electricVehicle || EnumsQuoteElectricVehicle.No,
    assetCondition: data.assetInformation.assetCondition,
    nvic: data.assetInformation.assetNvic || '',
    assetRetailValue: parseInt(data.assetInformation.assetRetailValue || '0'),
    assetDealerValue: data.assetInformation.assetDealerValue
      ? parseInt(data.assetInformation.assetDealerValue)
      : undefined,
    assetYear: data.assetInformation.yearOfManufacture,
    businessIncomeVerificationMethod: data.applicantSituationCommercial.incomeVerificationMethod,
    abnRegisteredTerm: data.applicantSituationCommercial.abnRegisteredDate
      ? format(data.applicantSituationCommercial.abnRegisteredDate ?? '', DateFormat.YEAR_MONTH_DAY)
      : undefined,
    gstRegisteredTerm: data.applicantSituationCommercial.isGstRegistered
      ? format(data.applicantSituationCommercial.gstRegistrationDate ?? '', DateFormat.YEAR_MONTH_DAY)
      : undefined,
    purchasePrice: data.loanRequirements.purchasePrice ? maskitoParseNumber(data.loanRequirements.purchasePrice) : 0,
    deposit: data.loanRequirements.cashDeposit ? maskitoParseNumber(data.loanRequirements.cashDeposit) : 0,
    tradeInValue: data.loanRequirements.tradeInValue ? maskitoParseNumber(data.loanRequirements.tradeInValue) : 0,
    payoutAmount: data.loanRequirements.payoutAmount ? maskitoParseNumber(data.loanRequirements.payoutAmount) : 0,
    amountRequired: data.loanRequirements.requiredLoanAmount
      ? maskitoParseNumber(data.loanRequirements.requiredLoanAmount)
      : 0,
    balloon: {
      method: data.loanRequirements.balloon.method,
      amount: data.loanRequirements.balloon.amount,
      percentage: data.loanRequirements.balloon.percentage,
    },
    termRequested: data.loanRequirements.preferredLoanTerm,
    isGstRegistered: data.applicantSituationCommercial.isGstRegistered,
    brokerageMethod: data.quoteCustomisation.brokerageMethod,
    paymentTerms: data.loanRequirements.paymentTerms,
    employmentStatus: data.applicantSituationCommercial.employmentType,
    residentialStatus: data.applicantSituationCommercial.residentialStatus,
    propertyOwner: ownsProperty,
    creditStatus: data.applicantSituationCommercial.creditDefaults,
    previouslyBankrupt: data.applicantSituationCommercial.bankruptcyClaimed,
    hasCreditScore: data.applicantSituationCommercial.hasCreditScore,
    creditScore: data.applicantSituationCommercial.creditScore || undefined,
    requestedBrokerFee: transformCurrencyToStringNumeric(data.quoteCustomisation.originationFee || '0'),
    preferredRate:
      data.quoteCustomisation.brokerageMethod === BrokerageMethods.preferredRate
        ? data.quoteCustomisation.preferredRate
        : '',
    brokerageAmount:
      data.quoteCustomisation.brokerageMethod !== BrokerageMethods.preferredRate &&
      data.quoteCustomisation.brokerageAmount
        ? maskitoParseNumber(data.quoteCustomisation.brokerageAmount)
        : 0,
    customerDiscountRate: '0',
    template: isTemplate,
  };
};

const brokerageMethod = (method?: string | null) => {
  switch (method) {
    case BrokerageMethods.preferredRate:
      return BrokerageMethods.preferredRate;
    case BrokerageMethods.percent:
      return BrokerageMethods.percent;
    case BrokerageMethods.dollar:
    default:
      return BrokerageMethods.dollar;
  }
};
