import { NodifiEnumValuesFrequency } from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';

export const editAccommodationExpensesFormSchema = z.object({
  kind: z.string().nullable(),
  paymentAmount: z.string().transform(removeNonNumeric),
  paymentFrequency: z.nativeEnum(NodifiEnumValuesFrequency).nullable(),
  people: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
});

export type EditAccommodationExpensesFormSchemaType = z.infer<typeof editAccommodationExpensesFormSchema>;
