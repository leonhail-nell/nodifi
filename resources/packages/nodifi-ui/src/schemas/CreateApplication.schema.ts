import { EnumsApplicationsApplicationFormType, EnumsApplicationsProductType } from '@nodifi/types';
import z from 'zod';

export const createApplicationSchema = z.object({
  assignTo: z.string(),
  applicationType: z.nativeEnum(EnumsApplicationsApplicationFormType),
  isForBusiness: z.boolean(),
  productType: z.nativeEnum(EnumsApplicationsProductType).nullable(),
});

export type CreateApplicationSchemaType = z.infer<typeof createApplicationSchema>;
