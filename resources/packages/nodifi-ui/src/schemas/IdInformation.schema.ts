import { t } from '@nodifi/i18n';
import { NodifiEnumValuesCountry, NodifiEnumValuesMedicareColourOfCard, NodifiEnumValuesState } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isBefore } from 'date-fns';
import z from 'zod';
import { isNonFutureDate, isNull } from '../utils';

export const idInformationSchema = z.object({
  driversLicence: z.object({
    licenceNumber: z.string(),
    expiryDate: z.date().or(z.null()).transform(dateInUtc),
    state: z.nativeEnum(NodifiEnumValuesState).or(z.null()),
    cardNumber: z.string(),
    hasDriversLicenseInformation: z.boolean(),
  }),
  medicare: z.object({
    number: z
      .string()
      .min(10, { message: t('maskedNumber.medicare', { ns: 'fields' }) })
      .or(z.literal('')),
    expiryDate: z.date().or(z.null()).transform(dateInUtc),
    cardPosition: z.string(),
    cardType: z
      .union([
        z.literal(NodifiEnumValuesMedicareColourOfCard.Green),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Blue),
        z.literal(NodifiEnumValuesMedicareColourOfCard.Yellow),
      ])
      .or(z.null()),
    hasMedicareInformation: z.boolean(),
  }),
  passport: z
    .object({
      number: z.string(),
      countryOfIssue: z.nativeEnum(NodifiEnumValuesCountry).or(z.null()),
      issueDate: z
        .date()
        .or(z.null())
        .transform(dateInUtc)
        .refine((v) => (isNull(v) ? true : isNonFutureDate(v)), {
          message: t('date.past', { ns: 'fields' }),
        }),
      expiryDate: z.date().or(z.null()).transform(dateInUtc),
      hasPassportInformation: z.boolean(),
    })
    .superRefine(({ issueDate, expiryDate }, ctx) => {
      if (issueDate && expiryDate && isBefore(expiryDate, issueDate)) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          path: ['expiryDate'],
          message: t('date.after', { ns: 'fields', date: 'Issue date' }),
        });
      }
    }),
  proofOfAge: z.object({
    number: z.string(),
    state: z.nativeEnum(NodifiEnumValuesState).or(z.null()),
    hasProofOfAgeInformation: z.boolean(),
  }),
});

export type IdInformationSchemaType = z.infer<typeof idInformationSchema>;
