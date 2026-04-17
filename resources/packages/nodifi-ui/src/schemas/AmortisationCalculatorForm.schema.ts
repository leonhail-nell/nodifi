import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  EnumsRepaymentType,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPaymentTerm,
} from '@nodifi/types';
import { dateInUtc, itemExists } from '@nodifi/utils';
import { z } from 'zod';

export const amortisationCalculatorFormSchema = z
  .object({
    name: z.string(),
    lender: z.string().nullable(),
    otherLenderName: z.string(),
    type: z.enum(EnumsApplicationsProductType),
    estimatedSettlementDate: z.date().transform(dateInUtc).nullable(),
    purchaseAmountExGst: z.string(),
    isGstExempt: z.boolean(),
    purchaseAmount: z.string(),
    cashDeposit: z.string(),
    tradeInAmount: z.string(),
    payoutAmount: z.string(),
    financedPolicies: z.string(),
    isCarLoan: z.boolean(),
    lctApplies: z.boolean(),
    fuelEfficient: z.boolean(),
    gstFreeAmount: z.string(),
    paymentTerms: z.enum(NodifiEnumValuesPaymentTerm),
    loanReason: z.string(),
    term: z.string().refine((value) => Number(value) > 0, { error: 'Term must be greater than 0' }),
    paymentFrequency: z.union([
      z.literal(NodifiEnumValuesFrequency.Weekly),
      z.literal(NodifiEnumValuesFrequency.Fortnightly),
      z.literal(NodifiEnumValuesFrequency.Monthly),
      z.literal(NodifiEnumValuesFrequency.HalfYearly),
      z.literal(NodifiEnumValuesFrequency.Quarterly),
      z.literal(NodifiEnumValuesFrequency.Annual),
      z.literal('Structured'),
    ]),
    wholesaleRate: z.string().refine((value) => Number(value) > 0, { error: 'Rate must be greater than 0%' }),
    balloon: z.object({
      method: z.nativeEnum(EnumsFinancialMethod),
      amount: z.string(),
      percentage: z.string(),
    }),
    originationFee: z.string(),
    originationFeeFinanced: z.boolean(),
    lenderRebate: z.string(),
    establishmentFee: z.string(),
    establishmentFeeFinanced: z.boolean(),
    riskFee: z.string(),
    riskFeeFinanced: z.boolean(),
    ppsrFee: z.string(),
    ppsrFeeFinanced: z.boolean(),
    otherBankFees: z.string(),
    otherBankFeesFinanced: z.boolean(),
    monthlyFee: z.string(),
    upfrontFees: z.string(),
    financedFees: z.string(),
    brokerage: z.object({
      method: z.union([z.literal('$'), z.literal('%')]),
      amount: z.string(),
      percentage: z.string(),
    }),
    itcApplies: z.boolean(),
    regularRepaymentAdjustment: z.string(),
    structuredPayments: z.array(
      z.object({
        period: z.number(),
        date: z.string(),
        paymentAmount: z.string(),
        plusRegularPayment: z.boolean(),
      })
    ),
    notes: z.string(),
    repaymentType: z.enum(EnumsRepaymentType),
  })
  .superRefine(
    ({ type, purchaseAmount, cashDeposit, tradeInAmount, payoutAmount, financedPolicies, balloon, brokerage }, ctx) => {
      if (
        itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.ConsumerLoan,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) &&
        Number(purchaseAmount) -
          Number(cashDeposit) -
          Number(tradeInAmount) +
          Number(payoutAmount) +
          Number(financedPolicies) <
          0
      ) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Amount required must be positive',
          path: ['purchaseAmount'],
        });
      }

      if (
        itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.ConsumerLoan,
            EnumsApplicationsProductType.PersonalLoan,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) &&
        balloon.method === EnumsFinancialMethod.Dollar &&
        Number(balloon.amount) >
          Number(purchaseAmount) -
            Number(cashDeposit) -
            Number(tradeInAmount) +
            Number(payoutAmount) +
            Number(financedPolicies)
      ) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Net balloon must be less than the amount required',
          path: ['balloon', 'amount'],
        });
      }

      if (
        itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) &&
        brokerage.method === EnumsFinancialMethod.Dollar &&
        Number(brokerage.amount) >
          Number(purchaseAmount) -
            Number(cashDeposit) -
            Number(tradeInAmount) +
            Number(payoutAmount) +
            Number(financedPolicies)
      ) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Net brokerage must be less than the amount required',
          path: ['brokerage', 'amount'],
        });
      }

      if (
        itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.ConsumerLoan,
            EnumsApplicationsProductType.PersonalLoan,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) &&
        balloon.method === EnumsFinancialMethod.Percentage &&
        Number(balloon.percentage) > 100
      ) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Net balloon must be less than 100%',
          path: ['balloon', 'amount'],
        });
      }

      if (
        itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) &&
        brokerage.method === EnumsFinancialMethod.Percentage &&
        Number(brokerage.percentage) > 100
      ) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Net brokerage must be less than 100%',
          path: ['brokerage', 'amount'],
        });
      }
    }
  );

export type AmortisationCalculatorFormSchemaType = z.infer<typeof amortisationCalculatorFormSchema>;
