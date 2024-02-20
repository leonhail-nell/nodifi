import { NodifiEnumValuesCountry, NodifiEnumValuesMedicareColourOfCard, NodifiEnumValuesState } from '@/types/enums';
import { isAfter } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const idInformationSchema = z.object({
  driversLicense: z.object({
    licenseNumber: z.string(),
    expiryDate: z.date().or(z.null()),
    state: z.nativeEnum(NodifiEnumValuesState).or(z.null()),
    cardNumber: z.string(),
  }),
  medicare: z.object({
    number: z.string(),
    expiryDate: z.date().or(z.null()),
    cardPosition: z.string(),
    cardType: z
      .union([
        z.literal(NodifiEnumValuesMedicareColourOfCard.Green),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Blue),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Yellow),
      ])
      .or(z.undefined()),
  }),
  passport: z
    .object({
      number: z.string(),
      countryOfIssue: z.nativeEnum(NodifiEnumValuesCountry).or(z.null()),
      issueDate: z.date().or(z.null()),
      expiryDate: z.date().or(z.null()),
    })
    .superRefine(({ issueDate, expiryDate }, ctx) => {
      if (issueDate && expiryDate && isAfter(expiryDate, issueDate)) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          path: ['expiryDate'],
          message: t('date.after', { ns: 'fields', date: 'Issue date' }),
        });
      }
    }),
  proofOfAge: z.object({
    number: z.string(),
    issuingState: z.nativeEnum(NodifiEnumValuesState).or(z.null()),
  }),
});

export type IdInformationSchemaType = z.infer<typeof idInformationSchema>;
