import { EnumsConsumerAssetCustomerPriority } from '@nodifi/types';
import z from 'zod';

export const customerPrioritiesFormSchema = z.object({
  customerPriorities: z.array(z.nativeEnum(EnumsConsumerAssetCustomerPriority)),
  otherCustomerPriorities: z.string(),
});

export type CustomerPrioritiesSchemaType = z.infer<typeof customerPrioritiesFormSchema>;
