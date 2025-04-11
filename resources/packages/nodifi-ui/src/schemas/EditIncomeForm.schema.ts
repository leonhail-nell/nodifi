import { NodifiEnumKindsIncome, NodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { differenceInMonths } from 'date-fns';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';
import { incomeSplitFormSchema } from './IncomeSplitForm.schema';
import { individualIncomeAdditionalPackageFormSchema } from './IndividualIncomeAdditionalPackageForm.schema';
import { individualIncomeBaseSalaryFormSchema } from './IndividualIncomeBaseSalaryForm.schema';
import { individualIncomeBusinessDetailsFormSchema } from './IndividualIncomeBusinessDetailsForm.schema';
import { individualIncomeDetailsFormSchema } from './IndividualIncomeDetailsForm.schema';
import { individualIncomeEmployerDetailsFormSchema } from './IndividualIncomeEmployerDetailsForm.schema';
import { individualIncomeOverviewFormSchema } from './IndividualIncomeOverviewForm.schema';
import { individualIncomeRentalAssetDetailsFormSchema } from './IndividualIncomeRentalAssetDetailsForm.schema';

export const editIncomeFormSchema = z
  .object({
    kind: z.string(),
    situation: z.enum([
      NodifiEnumValuesIncomeSituation.Current,
      NodifiEnumValuesIncomeSituation.Previous,
      NodifiEnumValuesIncomeSituation.Secondary,
    ]),
  })
  .merge(individualIncomeDetailsFormSchema)
  .merge(individualIncomeOverviewFormSchema)
  .merge(individualIncomeEmployerDetailsFormSchema)
  .merge(individualIncomeBusinessDetailsFormSchema)
  .merge(incomeSplitFormSchema)
  .merge(individualIncomeBaseSalaryFormSchema)
  .merge(individualIncomeAdditionalPackageFormSchema)
  .merge(individualIncomeRentalAssetDetailsFormSchema)
  .merge(
    z.object({
      propertyAddress: addressFieldFormSchema,
    })
  )
  .superRefine((data, ctx) => {
    if (
      data.situation === NodifiEnumValuesIncomeSituation.Current &&
      data.kind === NodifiEnumKindsIncome.RentalIncome &&
      data.individualIncomeRentalAssetDetails.assignedTo.length === 0
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Assigned to is required',
        path: ['individualIncomeRentalAssetDetails.assignedTo'],
      });
    }

    if (
      data.individualIncome.startDate &&
      differenceInMonths(new Date(), data.individualIncome.startDate) <= 6 &&
      data.individualIncome.onProbation === null &&
      data.kind === NodifiEnumKindsIncome.PAYGEmployment &&
      data.situation !== NodifiEnumValuesIncomeSituation.Previous
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'On probation is required',
        path: ['individualIncome.onProbation'],
      });
    }
  });

export type EditIncomeFormSchemaType = z.infer<typeof editIncomeFormSchema>;
