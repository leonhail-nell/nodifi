import * as yup from 'yup';

export const loanRequirementsFormSchema = yup.object({
  purchasePrice: yup.string().label('Purchase price').default('').required(),
  cashDeposit: yup.string().label('Cash deposit').default('').required(),
  tradeInValue: yup.string().label('Trade in value').default('').required(),
  payoutAmount: yup.string().label('Payout amount').default('').required(),
  requiredLoanAmount: yup.string().label('Required loan amount').default('').required(),
  balloonMethod: yup.string().label('Balloon method').default('$').oneOf(['$', '%']).required(),
  balloon: yup.string().label('Balloon').default('').required(),
  preferredLoanTerm: yup
    .number()
    .label('Preferred loan term')
    .default(12)
    .oneOf([12, 24, 36, 48, 60, 72, 84])
    .required(),
});

export type LoanRequirementsFormSchemaType = yup.InferType<typeof loanRequirementsFormSchema>;

export const loanRequirementsFormDefaultValues = loanRequirementsFormSchema.cast({});
