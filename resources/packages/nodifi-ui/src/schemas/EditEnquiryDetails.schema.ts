import { EnumsLeadsBestTimeToContact, EnumsLeadsPurpose, EnumsProductType } from '@nodifi/types';
import { z } from 'zod';

export const editEnquiryDetailsSchema = z.object({
  leadPurpose: z.enum(EnumsLeadsPurpose).nullable(),
  enquiryAmount: z.string().nullable(),
  loanType: z.enum(EnumsProductType).nullable(),
  bestTimeToContact: z.enum(EnumsLeadsBestTimeToContact).nullable(),
  numberOfAttempts: z.string().refine((value) => Number(value) >= 0 && Number(value) <= 999, {
    message: 'Number of attempts must be between 0 and 999',
  }),
});

export type EditEnquiryDetailsSchemaType = z.infer<typeof editEnquiryDetailsSchema>;
