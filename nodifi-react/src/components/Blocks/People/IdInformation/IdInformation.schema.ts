import { NodifiEnumValuesCountry, NodifiEnumValuesMedicareColourOfCard, NodifiEnumValuesState } from '@/types/enums';
import z from 'zod';

export const idInformationSchema = z.object({
  driversLicense: z.object({
    licenseNumber: z.string(),
    expiryDate: z.date().or(z.undefined()),
    state: z.nativeEnum(NodifiEnumValuesState).or(z.undefined()),
    cardNumber: z.string(),
  }),
  medicare: z.object({
    number: z.string(),
    expiryDate: z.date().or(z.undefined()),
    cardPosition: z.string(),
    cardType: z
      .union([
        z.literal(NodifiEnumValuesMedicareColourOfCard.Green),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Blue),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Yellow),
      ])
      .or(z.undefined()),
  }),
  passport: z.object({
    number: z.string(),
    countryOfIssue: z.nativeEnum(NodifiEnumValuesCountry).or(z.undefined()),
    issueDate: z.date().or(z.undefined()),
    expiryDate: z.date().or(z.undefined()),
  }),
  proofOfAge: z.object({
    number: z.string(),
    issuingState: z.nativeEnum(NodifiEnumValuesState).or(z.undefined()),
  }),
});

export type IdInformationSchemaType = z.infer<typeof idInformationSchema>;
