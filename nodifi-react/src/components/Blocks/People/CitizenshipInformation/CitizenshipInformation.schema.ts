import z from 'zod';

export const citizenshipInformationSchema = z.object({
  primaryCountryOfCitizenship: z.string().or(z.null()),
  secondaryCountryOfCitizenship: z.string().or(z.null()),
  visa: z.string(),
  visaExpiryDate: z.date().or(z.undefined()),
});

export type CitizenshipInformationSchemaType = z.infer<typeof citizenshipInformationSchema>;
