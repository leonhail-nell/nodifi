import { z } from 'zod';
import { customerPrioritiesFormSchema } from './CustomerPrioritiesForm.schema';
import { initialPreferencesFormSchema } from './InitialPreferencesForm.schema';

export const editPreferencesAndPrioritiesFormSchema = z.object({
  initialPreferences: initialPreferencesFormSchema,
  customerPriorities: customerPrioritiesFormSchema,
});

export type EditPreferencesAndPrioritiesFormSchemaType = z.infer<typeof editPreferencesAndPrioritiesFormSchema>;
