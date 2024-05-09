import { isFuture } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const citizenshipInformationSchema = z.object({
  primaryCountryOfCitizenship: z.string().or(z.null()),
  secondaryCountryOfCitizenship: z.string().or(z.null()),
  visa: z.string().or(z.null()),
  visaExpiryDate: z
    .date()
    .refine((value) => (value ? isFuture(value) : false), { message: t('date.future', { ns: 'fields' }) })
    .or(z.null()),
});

export type CitizenshipInformationSchemaType = z.infer<typeof citizenshipInformationSchema>;
