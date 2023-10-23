import * as yup from 'yup';

export const applicantSituationFormSchema = yup.object({
  dateOfBirth: yup.date().label('Date of birth').nullable().notOneOf([null]).default(null),
  employmentType: yup.string().label('Employment type').default('').required(),
  residentialStatus: yup.string().label('Residential status').default('').required(),
  hasInvestmentProperty: yup.string().label('Has investment property').default('').oneOf(['true', 'false']).required(),
  creditDefaults: yup.string().label('Has investment property').default('').oneOf(['true', 'false']).required(),
  bankruptcyClaimed: yup.string().label('Bankruptcy claimed').default('').oneOf(['true', 'false']).required(),
  hasCreditScore: yup.string().label('Has credit score').default('').oneOf(['true', 'false']).required(),
  creditScore: yup.string().label('Credit score').default('').required(),
  oneScore: yup.string().label('One score').default('').required(),
});

export type ApplicantSituationFormSchemaType = yup.InferType<typeof applicantSituationFormSchema>;

export const applicantSituationFormDefaultValues = applicantSituationFormSchema.cast({});
