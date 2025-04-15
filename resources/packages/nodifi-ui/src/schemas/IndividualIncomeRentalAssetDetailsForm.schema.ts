import { NodifiEnumKindsLiability } from '@nodifi/types';
import { z } from 'zod';
import { removeNonNumeric } from '../utils';

export const individualIncomeRentalAssetDetailsFormSchema = z.object({
  individualIncomeRentalAssetDetails: z.object({
    assignedTo: z.array(z.string()),
    assetValue: z.string().transform(removeNonNumeric),
    ownedOutright: z.boolean().nullable(),
    liabilityDetails: z.array(
      z.object({
        id: z.string().nullable(),
        kind: z.nativeEnum(NodifiEnumKindsLiability),
        amountOwing: z.string().transform(removeNonNumeric),
        amountFinanced: z.string().transform(removeNonNumeric),
        financialInstitution: z.string().nullable(),
        otherInstitution: z.string(),
        toBePaidOut: z.boolean().nullable(),
        paymentAmount: z.string().transform(removeNonNumeric),
        paymentFrequency: z.string().nullable(),
      })
    ),
  }),
});

export type IndividualIncomeRentalAssetDetailsFormSchemaType = z.infer<
  typeof individualIncomeRentalAssetDetailsFormSchema
>;
