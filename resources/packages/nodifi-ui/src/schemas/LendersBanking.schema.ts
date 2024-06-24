import { EnumsCommercialLendingConductRating } from '@/types/enums';
import { z } from 'zod';

export const lenderInfoSchema = z.object({
  label: z.string(),
  value: z.string(),
});

export const lendersBankingSchema = z.object({
  primaryBank: lenderInfoSchema.nullable(),
  otherLenders: z.array(lenderInfoSchema),
  yearsWithPrimaryBank: z.string(),
  financialConduct: z.nativeEnum(EnumsCommercialLendingConductRating).or(z.null()),
  atoConduct: z.nativeEnum(EnumsCommercialLendingConductRating).or(z.null()),
});

export type LendersBankingSchemaType = z.infer<typeof lendersBankingSchema>;
