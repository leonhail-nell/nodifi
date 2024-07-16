import { NodifiEnumKindsLiability } from '@/types/enums';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const individualIncomeRentalAssetDetailsFormSchema = z.object({
  individualIncomeRentalAssetDetails: z.object({
    assignedTo: z.array(z.string()).min(1, { message: 'Assigned to person is required' }),
    assetValue: z.string().transform(removeNonNumeric),
    ownedOutright: z.boolean().nullable(),
    liabilityDetails: z.array(
      z.object({
        id: z.string().nullable(),
        kind: z.nativeEnum(NodifiEnumKindsLiability),
        amountOwing: z.string().transform(removeNonNumeric),
        amountFinanced: z.string().transform(removeNonNumeric),
        financialInstitution: z.string().nullable(),
        otherInstitution: z.string().nullable(),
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
