import { EnumsApplicationsApplicationFormType, NodifiEnumValuesLoanType } from '@/types/enums';
import { z } from 'zod';

export const changeApplicationTypeSchema = z.object({
  type: z.nativeEnum(EnumsApplicationsApplicationFormType),
  loanType: z.nativeEnum(NodifiEnumValuesLoanType).nullable(),
  isForBusinessUse: z.boolean(),
});

export type ChangeApplicationTypeSchemaType = z.infer<typeof changeApplicationTypeSchema>;
