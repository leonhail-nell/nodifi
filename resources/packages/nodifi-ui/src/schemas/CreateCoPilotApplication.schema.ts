import { EnumsApplicationsApplicationFormType, NodifiEnumValuesLoanType } from '@/types/enums';
import { z } from 'zod';

export const createCoPilotApplicationSchema = z.object({
  applicantType: z.nativeEnum(EnumsApplicationsApplicationFormType),
  loanType: z.nativeEnum(NodifiEnumValuesLoanType),
});

export type CreateCoPilotApplicationSchemaType = z.infer<typeof createCoPilotApplicationSchema>;
