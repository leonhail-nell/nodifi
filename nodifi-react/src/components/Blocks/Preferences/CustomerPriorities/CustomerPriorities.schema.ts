import z from 'zod';

export const customerPrioritiesFormSchema = z.object({
  customerPriorities: z.object({
    customerPriorities: z.array(z.string()).length(5),
    otherCustomerPriorities: z.string(),
  }),
});

export type CustomerPrioritiesSchemaType = z.infer<typeof customerPrioritiesFormSchema>;
