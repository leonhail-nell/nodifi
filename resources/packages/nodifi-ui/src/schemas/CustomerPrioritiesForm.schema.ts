import { EnumsConsumerAssetCustomerPriority } from '@/types/enums';
import z from 'zod';

export const customerPrioritiesFormSchema = z.object({
  customerPriorities: z.array(z.nativeEnum(EnumsConsumerAssetCustomerPriority)),
  otherCustomerPriorities: z.string(),
});

export type CustomerPrioritiesSchemaType = z.infer<typeof customerPrioritiesFormSchema>;
