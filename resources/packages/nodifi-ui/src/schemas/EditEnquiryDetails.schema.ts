import { EnumsLeadsBestTimeToContact, EnumsLeadsPurpose, EnumsProductType } from '@nodifi/types';
import { z } from 'zod';

export const editEnquiryDetailsSchema = z.object({
  leadPurpose: z.nativeEnum(EnumsLeadsPurpose).nullable(),
  enquiryAmount: z.string().nullable(),
  loanType: z.nativeEnum(EnumsProductType).nullable(),
  bestTimeToContact: z.nativeEnum(EnumsLeadsBestTimeToContact).nullable(),
  numberOfAttempts: z.string(),
});

export type EditEnquiryDetailsSchemaType = z.infer<typeof editEnquiryDetailsSchema>;
